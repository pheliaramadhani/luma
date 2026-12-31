<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_perintah_membuat_administrator_dengan_kata_sandi_terenkripsi(): void
    {
        $this->artisan('luma:create-admin')
            ->expectsQuestion('Name administrator', 'Admin Utama')
            ->expectsQuestion('Email administrator', 'Admin@LUMA.test')
            ->expectsQuestion('Password administrator', 'rahasiaAdmin123')
            ->expectsQuestion('Repeat password administrator', 'rahasiaAdmin123')
            ->assertSuccessful();

        $admin = User::query()->where('email', 'admin@luma.test')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->isActive());
        $this->assertSame('Admin Utama', $admin->name);
        $this->assertTrue(Hash::check('rahasiaAdmin123', $admin->password));
        $this->assertNotSame('rahasiaAdmin123', $admin->password);
        $this->assertNotNull($admin->email_verified_at);
    }

    public function test_perintah_menolak_konfirmasi_kata_sandi_yang_tidak_cocok(): void
    {
        $this->artisan('luma:create-admin')
            ->expectsQuestion('Name administrator', 'Admin Utama')
            ->expectsQuestion('Email administrator', 'admin@luma.test')
            ->expectsQuestion('Password administrator', 'rahasiaAdmin123')
            ->expectsQuestion('Repeat password administrator', 'rahasiaAdmin321')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'admin@luma.test']);
    }

    public function test_perintah_menolak_email_yang_sudah_terdaftar(): void
    {
        User::factory()->create(['email' => 'dipakai@luma.test']);

        $this->artisan('luma:create-admin', [
            '--name' => 'Admin Utama',
            '--email' => 'dipakai@luma.test',
        ])->assertFailed();

        $this->assertSame(1, User::query()->where('email', 'dipakai@luma.test')->count());
    }

    public function test_perintah_gagal_tanpa_opsi_saat_non_interaktif(): void
    {
        $this->artisan('luma:create-admin', ['--no-interaction' => true])
            ->assertFailed();

        $this->assertSame(0, User::query()->count());
    }

    public function test_perintah_tidak_menerima_email_tidak_valid(): void
    {
        $this->artisan('luma:create-admin', [
            '--name' => 'Admin Utama',
            '--email' => 'bukan-email',
        ])->assertFailed();

        $this->assertSame(0, User::query()->count());
    }
}
