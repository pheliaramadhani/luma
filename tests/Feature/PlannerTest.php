<?php

use App\Enums\PlannerStatus;
use App\Models\Assignment;
use App\Models\StudyPlan;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PlannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_dapat_menambah_rencana_belajar(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $response = $this->actingAs($user)->post(route('planner.store'), [
            'subject_id' => $subject->id,
            'title' => 'Review Bab 3',
            'notes' => 'Fokus pada contoh soal.',
            'start_at' => '2027-01-10T19:00',
            'end_at' => '2027-01-10T21:00',
            'status' => 'planned',
        ]);

        $response->assertRedirect(route('planner.index', ['month' => '2027-01']));
        $response->assertSessionHas('status');

        $plan = StudyPlan::query()->sole();
        $this->assertSame($subject->id, $plan->subject_id);
        $this->assertSame('Review Bab 3', $plan->title);
        $this->assertTrue($plan->start_at->equalTo(Carbon::parse('2027-01-10 19:00')));
        $this->assertTrue($plan->end_at->equalTo(Carbon::parse('2027-01-10 21:00')));
        $this->assertSame(PlannerStatus::Planned, $plan->status);
    }

    public function test_validasi_rencana_belajar_berlaku(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)
            ->from(route('planner.index'))
            ->post(route('planner.store'), [
                'subject_id' => $subject->id,
                'title' => '',
                'start_at' => '2027-01-10T21:00',
                'end_at' => '2027-01-10T19:00',
                'status' => 'tidak-ada',
            ])
            ->assertSessionHasErrors(['title', 'end_at', 'status']);

        $this->assertDatabaseCount('study_plans', 0);
    }

    public function test_pengguna_tidak_dapat_menambah_rencana_pada_mata_kuliah_orang_lain(): void
    {
        $user = User::factory()->create();
        $otherSubject = Subject::factory()->for(User::factory()->create())->create();

        $this->actingAs($user)->post(route('planner.store'), [
            'subject_id' => $otherSubject->id,
            'title' => 'Sisipan',
            'start_at' => '2027-01-10T19:00',
            'end_at' => '2027-01-10T20:00',
            'status' => 'planned',
        ])->assertForbidden();

        $this->assertDatabaseCount('study_plans', 0);
    }

    public function test_pengguna_dapat_mengubah_dan_menghapus_rencana(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $plan = StudyPlan::factory()->for($subject)->create([
            'start_at' => Carbon::parse('2027-01-10 19:00'),
            'end_at' => Carbon::parse('2027-01-10 20:00'),
        ]);

        $this->actingAs($user)->patch(route('planner.update', $plan), [
            'title' => 'Judul Baru',
            'notes' => 'Catatan baru.',
            'start_at' => '2027-01-11T08:00',
            'end_at' => '2027-01-11T09:30',
            'status' => 'completed',
        ])->assertRedirect(route('planner.index', ['month' => '2027-01']));

        $plan->refresh();
        $this->assertSame('Judul Baru', $plan->title);
        $this->assertSame(PlannerStatus::Completed, $plan->status);

        $this->actingAs($user)->patch(route('planner.status', $plan), [
            'status' => 'planned',
        ])->assertRedirect(route('planner.index', ['month' => '2027-01']));
        $this->assertSame(PlannerStatus::Planned, $plan->fresh()->status);

        $this->actingAs($user)->delete(route('planner.destroy', $plan))
            ->assertRedirect(route('planner.index', ['month' => '2027-01']));
        $this->assertDatabaseMissing('study_plans', ['id' => $plan->id]);
    }

    public function test_pengguna_tidak_dapat_mengubah_rencana_milik_orang_lain(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for(User::factory()->create())->create();
        $plan = StudyPlan::factory()->for($subject)->create(['title' => 'Milik Lain']);

        $this->actingAs($user)->patch(route('planner.update', $plan), [
            'title' => 'Diubah',
            'start_at' => '2027-01-10T19:00',
            'end_at' => '2027-01-10T20:00',
            'status' => 'planned',
        ])->assertForbidden();

        $this->actingAs($user)->patch(route('planner.status', $plan), ['status' => 'completed'])->assertForbidden();
        $this->actingAs($user)->delete(route('planner.destroy', $plan))->assertForbidden();

        $plan->refresh();
        $this->assertSame('Milik Lain', $plan->title);
        $this->assertSame(PlannerStatus::Planned, $plan->status);
    }

    public function test_kalender_menampilkan_rencana_dan_deadline_tugas_pengguna_saja(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $plan = StudyPlan::factory()->for($subject)->create([
            'title' => 'Belajar Malam',
            'start_at' => Carbon::parse('2027-01-10 19:00'),
            'end_at' => Carbon::parse('2027-01-10 20:00'),
        ]);
        Assignment::factory()->for($subject)->create([
            'title' => 'Kuis Januari',
            'deadline' => Carbon::parse('2027-01-12 23:59'),
        ]);

        $otherSubject = Subject::factory()->for(User::factory()->create())->create();
        StudyPlan::factory()->for($otherSubject)->create([
            'title' => 'Rencana Orang Lain',
            'start_at' => Carbon::parse('2027-01-10 19:00'),
            'end_at' => Carbon::parse('2027-01-10 20:00'),
        ]);

        $response = $this->actingAs($user)->get(route('planner.index', ['month' => '2027-01']));

        $response->assertOk();
        $response->assertSee('Belajar Malam');
        $response->assertSee('Kuis Januari');
        $response->assertDontSee('Rencana Orang Lain');
        $response->assertViewHas('monthPlans', fn ($plans) => $plans->contains('id', $plan->id));
    }

    public function test_bulan_tidak_valid_kembali_ke_bulan_berjalan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('planner.index', ['month' => '2027-99']))
            ->assertOk()
            ->assertViewHas('month', fn ($month) => $month->format('Y-m') === now()->format('Y-m'));
    }
}
