<?php

use App\Models\Assignment;
use App\Models\Material;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_materi_menampilkan_dan_menyaring_materi(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $subjectA = Subject::factory()->for($user)->create(['name' => 'Basis Data']);
        $subjectB = Subject::factory()->for($user)->create(['name' => 'Jaringan']);
        Material::factory()->for($subjectA)->create(['title' => 'Modul SQL']);
        Material::factory()->for($subjectB)->create(['title' => 'Slide TCP']);

        $otherSubject = Subject::factory()->for($other)->create();
        Material::factory()->for($otherSubject)->create(['title' => 'Materi Orang Lain']);

        $this->actingAs($user)
            ->get(route('materials.index'))
            ->assertOk()
            ->assertSee('Basis Data')
            ->assertSee('Jaringan')
            ->assertDontSee('Materi Orang Lain');

        $this->actingAs($user)
            ->get(route('materials.index', ['q' => 'SQL']))
            ->assertOk()
            ->assertSee('Modul SQL')
            ->assertDontSee('Slide TCP');

        $this->actingAs($user)
            ->get(route('materials.index', ['subject' => $subjectB->id]))
            ->assertOk()
            ->assertSee('Slide TCP')
            ->assertDontSee('Modul SQL');
    }

    public function test_halaman_tugas_menampilkan_dan_menyaring_tugas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create(['name' => 'Statistika']);

        Assignment::factory()->for($subject)->create(['title' => 'Kuis Regresi']);
        Assignment::factory()->for($subject)->overdue()->create(['title' => 'Laporan Terlambat']);
        Assignment::factory()->for($subject)->completed()->create(['title' => 'Tugas Selesai']);

        $this->actingAs($user)
            ->get(route('assignments.index'))
            ->assertOk()
            ->assertSee('Kuis Regresi')
            ->assertSee('Laporan Terlambat')
            ->assertSee('Tugas Selesai');

        $this->actingAs($user)
            ->get(route('assignments.index', ['filter' => 'overdue']))
            ->assertOk()
            ->assertSee('Laporan Terlambat')
            ->assertDontSee('Kuis Regresi');

        $this->actingAs($user)
            ->get(route('assignments.index', ['status' => 'completed']))
            ->assertOk()
            ->assertSee('Tugas Selesai')
            ->assertDontSee('Laporan Terlambat');

        $this->actingAs($user)
            ->get(route('assignments.index', ['q' => 'Regresi']))
            ->assertOk()
            ->assertSee('Kuis Regresi')
            ->assertDontSee('Tugas Selesai');
    }

    public function test_halaman_progres_menghitung_dari_topik_selesai(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create(['name' => 'Algoritma']);
        Topic::factory()->for($subject)->completed()->count(2)->create();
        Topic::factory()->for($subject)->inProgress()->create();
        Topic::factory()->for($subject)->create();

        $response = $this->actingAs($user)->get(route('progress.index'));

        $response->assertOk();
        $response->assertViewHas('progressPercent', 50);
        $response->assertViewHas('totalTopics', 4);
        $response->assertViewHas('completedTopics', 2);
        $response->assertViewHas('remainingTopics', 2);
        $response->assertSee('Algoritma');
        $response->assertSee('50%');
    }

    public function test_tamu_dan_admin_tidak_dapat_membuka_halaman_baru(): void
    {
        $this->get(route('materials.index'))->assertRedirect(route('login'));
        $this->get(route('assignments.index'))->assertRedirect(route('login'));
        $this->get(route('progress.index'))->assertRedirect(route('login'));
        $this->get(route('planner.index'))->assertRedirect(route('login'));

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('materials.index'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('assignments.index'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('progress.index'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('planner.index'))->assertRedirect(route('admin.dashboard'));
    }
}
