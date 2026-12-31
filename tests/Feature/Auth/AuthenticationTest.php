<?php

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_masuk_dapat_ditampilkan(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Enter');
    }

    public function test_pengguna_dapat_masuk_dan_diarahkan_ke_dasbor_pengguna(): void
    {
        $user = User::factory()->create([
            'email' => 'pengguna@luma.test',
            'password' => 'rahasia12345',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'pengguna@luma.test',
            'password' => 'rahasia12345',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard'));

        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_administrator_diarahkan_ke_dasbor_admin(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@luma.test',
            'password' => 'rahasia12345',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'ADMIN@luma.test',
            'password' => 'rahasia12345',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_pengguna_tidak_dapat_masuk_dengan_kata_sandi_salah(): void
    {
        User::factory()->create([
            'email' => 'pengguna@luma.test',
            'password' => 'rahasia12345',
        ]);

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'pengguna@luma.test',
            'password' => 'salah-total',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_akun_ditangguhkan_tidak_dapat_masuk(): void
    {
        User::factory()->suspended()->create([
            'email' => 'ditangguhkan@luma.test',
            'password' => 'rahasia12345',
        ]);

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'ditangguhkan@luma.test',
            'password' => 'rahasia12345',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Suspended', session('errors')->first('email'));
    }

    public function test_akun_dinonaktifkan_tidak_dapat_masuk(): void
    {
        User::factory()->deactivated()->create([
            'email' => 'nonaktif@luma.test',
            'password' => 'rahasia12345',
        ]);

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'nonaktif@luma.test',
            'password' => 'rahasia12345',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Deactivated', session('errors')->first('email'));
    }

    public function test_percobaan_masuk_dibatasi_setelah_lima_kegagalan(): void
    {
        User::factory()->create([
            'email' => 'pengguna@luma.test',
            'password' => 'rahasia12345',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login'), [
                'email' => 'pengguna@luma.test',
                'password' => 'kata-sandi-salah',
            ]);
        }

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'pengguna@luma.test',
            'password' => 'rahasia12345',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many', session('errors')->first('email'));
    }

    public function test_pengguna_dapat_keluar(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_tamu_diarahkan_ke_halaman_masuk_dari_dasbor(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_pengguna_yang_sudah_masuk_diarahkan_dari_halaman_tamu(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect(route('dashboard'));
        $this->actingAs($user)->get(route('register'))->assertRedirect(route('dashboard'));
    }

    public function test_status_akun_diperiksa_pada_setiap_permintaan(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $user->forceFill(['status' => AccountStatus::Suspended])->save();

        $response = $this->get(route('dashboard'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_dasbor_pengguna_menampilkan_nama_pengguna(): void
    {
        $user = User::factory()->create(['name' => 'Sari Wulandari']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Sari Wulandari')
            ->assertSee('No subjects yet');
    }

    public function test_akun_baru_memiliki_peran_pengguna_dan_status_aktif(): void
    {
        $this->assertSame('user', Role::User->value);
        $this->assertSame('active', AccountStatus::Active->value);
    }
}
