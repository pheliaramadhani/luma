<?php

use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dasbor_kosong_menampilkan_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('No subjects yet')
            ->assertSee('0%');
    }

    public function test_dasbor_menampilkan_statistik_nyata_pengguna(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $subject = Subject::factory()->for($user)->create(['name' => 'Statistika']);
        Topic::factory()->for($subject)->completed()->count(2)->create();
        Topic::factory()->for($subject)->inProgress()->create();
        Topic::factory()->for($subject)->create();

        // Data pengguna lain tidak boleh terbawa.
        $otherSubject = Subject::factory()->for($other)->create(['name' => 'Rahasia Lain']);
        Topic::factory()->for($otherSubject)->completed()->count(10)->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalSubjects', 1);
        $response->assertViewHas('totalTopics', 4);
        $response->assertViewHas('completedTopics', 2);
        $response->assertViewHas('inProgressTopics', 1);
        $response->assertViewHas('progressPercent', 50);
        $response->assertSee('Statistika');
        $response->assertDontSee('Rahasia Lain');
    }

    public function test_pengguna_baru_tidak_melihat_data_pengguna_lain(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $subject = Subject::factory()->for($other)->create(['name' => 'Milik Orang Lain']);
        Topic::factory()->for($subject)->inProgress()->create(['title' => 'Topik Orang Lain']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Milik Orang Lain')
            ->assertDontSee('Topik Orang Lain');
    }
}
