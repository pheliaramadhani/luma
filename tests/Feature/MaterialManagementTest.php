<?php

use App\Models\Material;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MaterialManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_pengguna_dapat_mengunggah_materi(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $file = UploadedFile::fake()->create('catatan.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)->post(route('materials.store', $subject), [
            'title' => 'Catatan Kuliah 1',
            'description' => 'Ringkasan pertemuan pertama.',
            'file' => $file,
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $response->assertSessionHas('status');

        $material = Material::query()->sole();

        $this->assertSame($subject->id, $material->subject_id);
        $this->assertSame('Catatan Kuliah 1', $material->title);
        $this->assertSame('catatan.pdf', $material->original_name);
        $this->assertSame('application/pdf', $material->mime_type);
        $this->assertSame(100 * 1024, $material->file_size);
        $this->assertStringStartsWith('materials/'.$user->id.'/', $material->file_path);
        Storage::disk('local')->assertExists($material->file_path);
    }

    public function test_validasi_materi_berlaku(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('materials.store', $subject), [
                'title' => '',
            ])
            ->assertSessionHasErrors(['title', 'file']);

        $invalidType = UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload');

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('materials.store', $subject), [
                'title' => 'Berkas Berbahaya',
                'file' => $invalidType,
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('materials', 0);
        $this->assertEmpty(Storage::disk('local')->allFiles());
    }

    public function test_berkas_melebihi_ukuran_maksimum_ditolak(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $file = UploadedFile::fake()->create('besar.pdf', 30000, 'application/pdf');

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('materials.store', $subject), [
                'title' => 'Berkas Besar',
                'file' => $file,
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('materials', 0);
    }

    public function test_pengguna_dapat_memperbarui_metadata_tanpa_mengganti_berkas(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)->post(route('materials.store', $subject), [
            'title' => 'Judul Lama',
            'file' => UploadedFile::fake()->create('materi.pdf', 50, 'application/pdf'),
        ]);

        $material = Material::query()->sole();
        $originalPath = $material->file_path;

        $response = $this->actingAs($user)->patch(route('materials.update', $material), [
            'title' => 'Judul Baru',
            'description' => 'Deskripsi baru.',
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $material->refresh();

        $this->assertSame('Judul Baru', $material->title);
        $this->assertSame('Deskripsi baru.', $material->description);
        $this->assertSame($originalPath, $material->file_path);
        Storage::disk('local')->assertExists($originalPath);
    }

    public function test_mengganti_berkas_menghapus_berkas_lama(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)->post(route('materials.store', $subject), [
            'title' => 'Materi',
            'file' => UploadedFile::fake()->create('lama.pdf', 50, 'application/pdf'),
        ]);

        $material = Material::query()->sole();
        $oldPath = $material->file_path;

        $this->actingAs($user)->patch(route('materials.update', $material), [
            'title' => 'Materi',
            'file' => UploadedFile::fake()->create('baru.pdf', 80, 'application/pdf'),
        ])->assertRedirect(route('subjects.show', $subject));

        $material->refresh();

        $this->assertNotSame($oldPath, $material->file_path);
        $this->assertSame('baru.pdf', $material->original_name);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($material->file_path);
    }

    public function test_pengguna_dapat_mengunduh_materi(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        Storage::disk('local')->put('materials/'.$user->id.'/contoh.pdf', 'isi berkas');

        $material = Material::factory()->for($subject)->create([
            'original_name' => 'modul-1.pdf',
            'file_path' => 'materials/'.$user->id.'/contoh.pdf',
        ]);

        $this->actingAs($user)
            ->get(route('materials.download', $material))
            ->assertOk()
            ->assertDownload('modul-1.pdf');
    }

    public function test_unduhan_gagal_bila_berkas_fisik_hilang(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $material = Material::factory()->for($subject)->create();

        $this->actingAs($user)
            ->get(route('materials.download', $material))
            ->assertNotFound();
    }

    public function test_pengguna_dapat_menghapus_materi_dan_berkasnya(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)->post(route('materials.store', $subject), [
            'title' => 'Materi',
            'file' => UploadedFile::fake()->create('materi.pdf', 50, 'application/pdf'),
        ]);

        $material = Material::query()->sole();
        $path = $material->file_path;

        $response = $this->actingAs($user)->delete(route('materials.destroy', $material));

        $response->assertRedirect(route('subjects.show', $subject));
        $this->assertDatabaseMissing('materials', ['id' => $material->id]);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_menghapus_mata_kuliah_menghapus_berkas_materi(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)->post(route('materials.store', $subject), [
            'title' => 'Materi',
            'file' => UploadedFile::fake()->create('materi.pdf', 50, 'application/pdf'),
        ]);

        $material = Material::query()->sole();
        $path = $material->file_path;

        $this->actingAs($user)->delete(route('subjects.destroy', $subject))
            ->assertRedirect(route('subjects.index'));

        $this->assertDatabaseCount('materials', 0);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_pengguna_tidak_dapat_mengakses_materi_milik_orang_lain(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::factory()->for($other)->create();

        Storage::disk('local')->put('materials/'.$other->id.'/rahasia.pdf', 'rahasia');

        $material = Material::factory()->for($subject)->create([
            'original_name' => 'rahasia.pdf',
            'file_path' => 'materials/'.$other->id.'/rahasia.pdf',
        ]);

        $this->actingAs($user)->get(route('materials.download', $material))->assertForbidden();
        $this->actingAs($user)->patch(route('materials.update', $material), [
            'title' => 'Diretas',
        ])->assertForbidden();
        $this->actingAs($user)->delete(route('materials.destroy', $material))->assertForbidden();
        $this->actingAs($user)->post(route('materials.store', $subject), [
            'title' => 'Sisipan',
            'file' => UploadedFile::fake()->create('sisipan.pdf', 10, 'application/pdf'),
        ])->assertForbidden();

        $this->assertDatabaseHas('materials', ['id' => $material->id, 'title' => $material->title]);
        Storage::disk('local')->assertExists('materials/'.$other->id.'/rahasia.pdf');
    }

    public function test_tamu_dan_admin_tidak_dapat_mengakses_materi(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $material = Material::factory()->for($subject)->create();

        $this->get(route('materials.download', $material))->assertRedirect(route('login'));

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->get(route('materials.download', $material))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_halaman_mata_kuliah_menampilkan_daftar_materi(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        Material::factory()->for($subject)->create(['title' => 'Modul Praktikum']);

        $this->actingAs($user)
            ->get(route('subjects.show', $subject))
            ->assertOk()
            ->assertSee('Modul Praktikum')
            ->assertSee('Upload material');
    }
}
