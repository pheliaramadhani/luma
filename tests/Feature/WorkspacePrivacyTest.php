<?php

use App\Models\Assignment;
use App\Models\Material;
use App\Models\StudyPlan;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WorkspacePrivacyTest extends TestCase
{
    use RefreshDatabase;

    private function makeWorkspace(User $user, string $label): array
    {
        $subject = Subject::factory()->for($user)->create(['name' => 'MK '.$label]);
        $topic = Topic::factory()->for($subject)->inProgress()->create(['title' => 'Topik '.$label]);
        $material = Material::factory()->for($subject)->create([
            'title' => 'Materi '.$label,
            'original_name' => 'materi-'.$label.'.pdf',
            'file_path' => 'materials/'.$user->id.'/'.$label.'.pdf',
        ]);
        $assignment = Assignment::factory()->for($subject)->create(['title' => 'Tugas '.$label]);
        $plan = StudyPlan::factory()->for($subject)->create([
            'title' => 'Rencana '.$label,
            'start_at' => Carbon::parse('2027-01-10 19:00'),
            'end_at' => Carbon::parse('2027-01-10 20:00'),
        ]);

        return compact('subject', 'topic', 'material', 'assignment', 'plan');
    }

    public function test_setiap_pengguna_hanya_melihat_mata_kuliah_miliknya(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $this->makeWorkspace($userA, 'A');
        $this->makeWorkspace($userB, 'B');

        $this->actingAs($userA)->get(route('subjects.index'))
            ->assertOk()->assertSee('MK A')->assertDontSee('MK B');

        $this->actingAs($userB)->get(route('subjects.index'))
            ->assertOk()->assertSee('MK B')->assertDontSee('MK A');
    }

    public function test_pengguna_tidak_dapat_mengakses_topik_milik_pengguna_lain_lewat_url_langsung(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $wsB = $this->makeWorkspace($userB, 'B');

        $this->actingAs($userA)->get(route('subjects.show', $wsB['subject']))->assertForbidden();
        $this->actingAs($userA)->patch(route('topics.update', $wsB['topic']), [
            'title' => 'Diretas',
            'status' => 'completed',
        ])->assertForbidden();
        $this->actingAs($userA)->patch(route('topics.status', $wsB['topic']), [
            'status' => 'completed',
        ])->assertForbidden();
        $this->actingAs($userA)->delete(route('topics.destroy', $wsB['topic']))->assertForbidden();

        $this->assertDatabaseHas('topics', ['id' => $wsB['topic']->id, 'title' => 'Topik B']);
    }

    public function test_pengguna_tidak_dapat_mengakses_atau_mengunduh_materi_milik_pengguna_lain(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $wsB = $this->makeWorkspace($userB, 'B');

        $this->actingAs($userA)->get(route('materials.index'))
            ->assertOk()->assertDontSee('Materi B');

        $this->actingAs($userA)->get(route('materials.download', $wsB['material']))->assertForbidden();
        $this->actingAs($userA)->patch(route('materials.update', $wsB['material']), [
            'title' => 'Diretas',
        ])->assertForbidden();
        $this->actingAs($userA)->delete(route('materials.destroy', $wsB['material']))->assertForbidden();

        $this->assertDatabaseHas('materials', ['id' => $wsB['material']->id, 'title' => 'Materi B']);
    }

    public function test_pengguna_tidak_dapat_mengakses_tugas_milik_pengguna_lain(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $wsB = $this->makeWorkspace($userB, 'B');

        $this->actingAs($userA)->get(route('assignments.index'))
            ->assertOk()->assertDontSee('Tugas B');

        $this->actingAs($userA)->patch(route('assignments.update', $wsB['assignment']), [
            'title' => 'Diretas',
            'deadline' => '2027-02-01T10:00',
            'status' => 'completed',
        ])->assertForbidden();
        $this->actingAs($userA)->patch(route('assignments.status', $wsB['assignment']), [
            'status' => 'completed',
        ])->assertForbidden();
        $this->actingAs($userA)->delete(route('assignments.destroy', $wsB['assignment']))->assertForbidden();

        $this->assertDatabaseHas('assignments', ['id' => $wsB['assignment']->id, 'title' => 'Tugas B']);
    }

    public function test_pengguna_tidak_dapat_mengakses_planner_milik_pengguna_lain(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $wsB = $this->makeWorkspace($userB, 'B');

        $this->actingAs($userA)->get(route('planner.index', ['month' => '2027-01']))
            ->assertOk()->assertDontSee('Rencana B');

        $this->actingAs($userA)->patch(route('planner.update', $wsB['plan']), [
            'title' => 'Diretas',
            'start_at' => '2027-01-11T08:00',
            'end_at' => '2027-01-11T09:00',
            'status' => 'completed',
        ])->assertForbidden();
        $this->actingAs($userA)->patch(route('planner.status', $wsB['plan']), [
            'status' => 'completed',
        ])->assertForbidden();
        $this->actingAs($userA)->delete(route('planner.destroy', $wsB['plan']))->assertForbidden();

        $this->assertDatabaseHas('study_plans', ['id' => $wsB['plan']->id, 'title' => 'Rencana B']);
    }

    public function test_pengguna_tidak_dapat_melihat_progres_milik_pengguna_lain(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $this->makeWorkspace($userA, 'A');
        $wsB = $this->makeWorkspace($userB, 'B');

        // User B menyelesaikan topiknya; tidak boleh memengaruhi statistik User A.
        $wsB['topic']->update(['status' => 'completed']);

        $this->actingAs($userA)->get(route('progress.index'))
            ->assertOk()
            ->assertSee('MK A')
            ->assertDontSee('MK B')
            ->assertDontSee('Topik B')
            ->assertViewHas('progressPercent', 0)
            ->assertViewHas('completedTopics', 0)
            ->assertViewHas('totalTopics', 1);
    }

    public function test_pencarian_tidak_membocorkan_data_pengguna_lain(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $this->makeWorkspace($userB, 'Rahasia');

        $this->actingAs($userA)->get(route('subjects.index', ['q' => 'Rahasia']))
            ->assertOk()->assertDontSee('MK Rahasia');
        $this->actingAs($userA)->get(route('materials.index', ['q' => 'Rahasia']))
            ->assertOk()->assertDontSee('Materi Rahasia');
        $this->actingAs($userA)->get(route('assignments.index', ['q' => 'Rahasia']))
            ->assertOk()->assertDontSee('Tugas Rahasia');
    }

    public function test_filter_mata_kuliah_milik_pengguna_lain_tidak_menampilkan_apa_pun(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $wsA = $this->makeWorkspace($userA, 'A');
        $wsB = $this->makeWorkspace($userB, 'B');

        $this->actingAs($userA)->get(route('materials.index', ['subject' => $wsB['subject']->id]))
            ->assertOk()->assertDontSee('Materi A')->assertDontSee('Materi B');
        $this->actingAs($userA)->get(route('assignments.index', ['subject' => $wsB['subject']->id]))
            ->assertOk()->assertDontSee('Tugas A')->assertDontSee('Tugas B');
        $this->actingAs($userA)->get(route('materials.index', ['subject' => $wsA['subject']->id]))
            ->assertOk()->assertSee('Materi A');
    }

    public function test_statistik_dasbor_terisolasi_antar_pengguna(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $this->makeWorkspace($userA, 'A');
        $wsB = $this->makeWorkspace($userB, 'B');
        $wsB['topic']->update(['status' => 'completed']);

        $this->actingAs($userA)->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('MK B')
            ->assertDontSee('Topik B')
            ->assertDontSee('Tugas B')
            ->assertDontSee('Materi B')
            ->assertViewHas('totalSubjects', 1)
            ->assertViewHas('completedTopics', 0)
            ->assertViewHas('progressPercent', 0);
    }
}
