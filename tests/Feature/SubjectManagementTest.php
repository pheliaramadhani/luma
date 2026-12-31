<?php

use App\Enums\TopicStatus;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_dapat_menambah_mata_kuliah(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('subjects.create'))->assertOk();

        $response = $this->actingAs($user)->post(route('subjects.store'), [
            'name' => 'Algoritma dan Struktur Data',
            'code' => 'if-2210',
            'semester' => '3',
            'credits' => 3,
            'description' => 'Dasar algoritma.',
        ]);

        $subject = Subject::query()->sole();

        $response->assertRedirect(route('subjects.show', $subject));
        $response->assertSessionHas('status');

        $this->assertSame($user->id, $subject->user_id);
        $this->assertSame('Algoritma dan Struktur Data', $subject->name);
        $this->assertSame('IF-2210', $subject->code);
        $this->assertSame(3, $subject->credits);
    }

    public function test_validasi_mata_kuliah_berlaku(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('subjects.create'))
            ->post(route('subjects.store'), [
                'name' => '',
                'credits' => 99,
            ]);

        $response->assertSessionHasErrors(['name', 'credits']);
        $this->assertDatabaseCount('subjects', 0);
    }

    public function test_nama_mata_kuliah_unik_per_pengguna(): void
    {
        $user = User::factory()->create();
        Subject::factory()->for($user)->create(['name' => 'Basis Data']);

        $this->actingAs($user)
            ->from(route('subjects.create'))
            ->post(route('subjects.store'), ['name' => 'Basis Data'])
            ->assertSessionHasErrors('name');

        // Pengguna lain tetap boleh memakai nama yang sama.
        $other = User::factory()->create();

        $this->actingAs($other)
            ->post(route('subjects.store'), ['name' => 'Basis Data'])
            ->assertRedirect();

        $this->assertDatabaseCount('subjects', 2);
    }

    public function test_daftar_mata_kuliah_hanya_menampilkan_milik_pengguna(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        Subject::factory()->for($user)->create(['name' => 'Mata Kuliah Saya']);
        Subject::factory()->for($other)->create(['name' => 'Mata Kuliah Orang Lain']);

        $this->actingAs($user)
            ->get(route('subjects.index'))
            ->assertOk()
            ->assertSee('Mata Kuliah Saya')
            ->assertDontSee('Mata Kuliah Orang Lain');
    }

    public function test_pengguna_dapat_melihat_detail_mata_kuliah(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create(['name' => 'Jaringan Komputer']);
        Topic::factory()->for($subject)->create(['title' => 'Model OSI']);

        $this->actingAs($user)
            ->get(route('subjects.show', $subject))
            ->assertOk()
            ->assertSee('Jaringan Komputer')
            ->assertSee('Model OSI');
    }

    public function test_pengguna_dapat_memperbarui_mata_kuliah(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create(['name' => 'Nama Lama']);

        $this->actingAs($user)->get(route('subjects.edit', $subject))->assertOk();

        $response = $this->actingAs($user)->patch(route('subjects.update', $subject), [
            'name' => 'Nama Baru',
            'code' => 'IF-100',
            'credits' => 2,
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $this->assertSame('Nama Baru', $subject->fresh()->name);
        $this->assertSame('IF-100', $subject->fresh()->code);
    }

    public function test_pengguna_dapat_menghapus_mata_kuliah_beserta_topiknya(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        Topic::factory()->count(2)->for($subject)->create();

        $response = $this->actingAs($user)->delete(route('subjects.destroy', $subject));

        $response->assertRedirect(route('subjects.index'));
        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
        $this->assertDatabaseCount('topics', 0);
    }

    public function test_pengguna_tidak_dapat_mengakses_mata_kuliah_milik_orang_lain(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::factory()->for($other)->create(['name' => 'Rahasia']);

        $this->actingAs($user)->get(route('subjects.show', $subject))->assertForbidden();
        $this->actingAs($user)->get(route('subjects.edit', $subject))->assertForbidden();
        $this->actingAs($user)->patch(route('subjects.update', $subject), ['name' => 'Diretas'])->assertForbidden();
        $this->actingAs($user)->delete(route('subjects.destroy', $subject))->assertForbidden();

        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'name' => 'Rahasia']);
    }

    public function test_tamu_dan_admin_tidak_dapat_membuka_modul_mata_kuliah(): void
    {
        $this->get(route('subjects.index'))->assertRedirect(route('login'));

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('subjects.index'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_progres_mata_kuliah_dihitung_dari_topik_selesai(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->assertSame(0, $subject->progressPercent());

        Topic::factory()->for($subject)->create(['status' => TopicStatus::Completed]);
        Topic::factory()->for($subject)->inProgress()->create();
        Topic::factory()->for($subject)->create(['status' => TopicStatus::NotStarted]);
        Topic::factory()->for($subject)->completed()->create();

        // 2 dari 4 topik selesai = 50%.
        $this->assertSame(50, $subject->fresh()->progressPercent());
    }
}
