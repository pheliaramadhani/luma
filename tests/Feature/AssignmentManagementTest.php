<?php

use App\Enums\AssignmentStatus;
use App\Models\Assignment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AssignmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_dapat_menambah_tugas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $response = $this->actingAs($user)->post(route('assignments.store', $subject), [
            'title' => 'Laporan Praktikum 1',
            'description' => 'Format PDF, kumpul daring.',
            'deadline' => '2026-12-31T23:59',
            'status' => 'not_started',
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $response->assertSessionHas('status');

        $assignment = Assignment::query()->sole();
        $this->assertSame($subject->id, $assignment->subject_id);
        $this->assertSame('Laporan Praktikum 1', $assignment->title);
        $this->assertTrue($assignment->deadline->equalTo(Carbon::parse('2026-12-31 23:59')));
        $this->assertSame(AssignmentStatus::NotStarted, $assignment->status);
    }

    public function test_validasi_tugas_berlaku(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('assignments.store', $subject), [
                'title' => '',
                'deadline' => 'bukan-tanggal',
                'status' => 'tidak-ada',
            ])
            ->assertSessionHasErrors(['title', 'deadline', 'status']);

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('assignments.store', $subject), [
                'title' => 'Tanpa Deadline',
                'status' => 'not_started',
            ])
            ->assertSessionHasErrors('deadline');

        $this->assertDatabaseCount('assignments', 0);
    }

    public function test_judul_tugas_unik_per_mata_kuliah(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        Assignment::factory()->for($subject)->create(['title' => 'Kuis 1']);

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('assignments.store', $subject), [
                'title' => 'Kuis 1',
                'deadline' => '2026-12-31T23:59',
                'status' => 'not_started',
            ])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('assignments', 1);
    }

    public function test_pengguna_dapat_memperbarui_detail_tugas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $assignment = Assignment::factory()->for($subject)->create([
            'title' => 'Judul Lama',
            'deadline' => now()->addDays(3),
        ]);

        $response = $this->actingAs($user)->patch(route('assignments.update', $assignment), [
            'title' => 'Judul Baru',
            'description' => 'Deskripsi baru.',
            'deadline' => '2027-01-15T10:30',
            'status' => 'in_progress',
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $assignment->refresh();

        $this->assertSame('Judul Baru', $assignment->title);
        $this->assertSame('Deskripsi baru.', $assignment->description);
        $this->assertTrue($assignment->deadline->equalTo(Carbon::parse('2027-01-15 10:30')));
        $this->assertSame(AssignmentStatus::InProgress, $assignment->status);
    }

    public function test_pengguna_dapat_mengubah_status_tugas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $assignment = Assignment::factory()->for($subject)->create();

        $response = $this->actingAs($user)->patch(route('assignments.status', $assignment), [
            'status' => 'completed',
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $this->assertSame(AssignmentStatus::Completed, $assignment->fresh()->status);
    }

    public function test_pengguna_dapat_menghapus_tugas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $assignment = Assignment::factory()->for($subject)->create();

        $response = $this->actingAs($user)->delete(route('assignments.destroy', $assignment));

        $response->assertRedirect(route('subjects.show', $subject));
        $this->assertDatabaseMissing('assignments', ['id' => $assignment->id]);
    }

    public function test_menghapus_mata_kuliah_menghapus_tugas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        Assignment::factory()->for($subject)->count(2)->create();

        $this->actingAs($user)->delete(route('subjects.destroy', $subject))
            ->assertRedirect(route('subjects.index'));

        $this->assertDatabaseCount('assignments', 0);
    }

    public function test_pengguna_tidak_dapat_mengakses_tugas_milik_orang_lain(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::factory()->for($other)->create();
        $assignment = Assignment::factory()->for($subject)->create(['title' => 'Milik Lain']);

        $this->actingAs($user)->post(route('assignments.store', $subject), [
            'title' => 'Sisipan',
            'deadline' => '2026-12-31T23:59',
            'status' => 'not_started',
        ])->assertForbidden();

        $this->actingAs($user)->patch(route('assignments.update', $assignment), [
            'title' => 'Diubah',
            'deadline' => '2026-12-31T23:59',
            'status' => 'completed',
        ])->assertForbidden();

        $this->actingAs($user)->patch(route('assignments.status', $assignment), [
            'status' => 'completed',
        ])->assertForbidden();

        $this->actingAs($user)->delete(route('assignments.destroy', $assignment))->assertForbidden();

        $assignment->refresh();
        $this->assertSame('Milik Lain', $assignment->title);
        $this->assertSame(AssignmentStatus::NotStarted, $assignment->status);
        $this->assertDatabaseCount('assignments', 1);
    }

    public function test_tamu_dan_admin_tidak_dapat_mengakses_tugas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $assignment = Assignment::factory()->for($subject)->create();

        $this->get(route('subjects.show', $subject))->assertRedirect(route('login'));

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->patch(route('assignments.status', $assignment), [
            'status' => 'completed',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertSame(AssignmentStatus::NotStarted, $assignment->fresh()->status);
    }

    public function test_halaman_mata_kuliah_menampilkan_daftar_tugas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        Assignment::factory()->for($subject)->overdue()->create(['title' => 'Tugas Terlambat']);

        $this->actingAs($user)
            ->get(route('subjects.show', $subject))
            ->assertOk()
            ->assertSee('Tugas Terlambat')
            ->assertSee('Overdue')
            ->assertSee('Add assignment');
    }

    public function test_dasbor_menampilkan_tugas_mendatang_dan_jumlah_terlambat(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create(['name' => 'Basis Data']);

        Assignment::factory()->for($subject)->create([
            'title' => 'Tugas Mendatang',
            'deadline' => now()->addDays(2),
        ]);
        Assignment::factory()->for($subject)->completed()->create([
            'title' => 'Tugas Selesai',
            'deadline' => now()->addDay(),
        ]);
        Assignment::factory()->for($subject)->count(2)->overdue()->create();

        $otherSubject = Subject::factory()->for(User::factory()->create())->create();
        Assignment::factory()->for($otherSubject)->create(['title' => 'Tugas Orang Lain']);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('overdueAssignments', 2);
        $response->assertSee('Tugas Mendatang');
        $response->assertDontSee('Tugas Orang Lain');
        $response->assertSee('2 overdue assignments');
    }
}
