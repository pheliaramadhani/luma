<?php

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_pendaftaran_dapat_ditampilkan(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Create LUMA account');
    }

    public function test_pendaftaran_membuat_akun_pengguna_aktif(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Rani Pratama',
            'email' => 'rani@luma.test',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'rani@luma.test')->firstOrFail();

        $this->assertSame(Role::User, $user->role);
        $this->assertSame(AccountStatus::Active, $user->status);
        $this->assertTrue(Hash::check('rahasia12345', $user->password));
        $this->assertNotSame('rahasia12345', $user->password);
        $this->assertNotNull($user->last_login_at);
    }

    public function test_masukan_peran_dan_status_dari_pengguna_diabaikan(): void
    {
        $this->post(route('register'), [
            'name' => 'Penyusup',
            'email' => 'penyusup@luma.test',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
            'role' => 'admin',
            'status' => 'suspended',
        ])->assertRedirect(route('dashboard'));

        $user = User::query()->where('email', 'penyusup@luma.test')->firstOrFail();

        $this->assertSame(Role::User, $user->role);
        $this->assertSame(AccountStatus::Active, $user->status);
    }

    public function test_email_harus_unik(): void
    {
        User::factory()->create(['email' => 'sama@luma.test']);

        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'Nama Lain',
            'email' => 'sama@luma.test',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_kata_sandi_lemah_ditolak(): void
    {
        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'Nama Lain',
            'email' => 'lemah@luma.test',
            'password' => 'hanyahuruf',
            'password_confirmation' => 'hanyahuruf',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'lemah@luma.test']);
    }

    public function test_konfirmasi_kata_sandi_harus_cocok(): void
    {
        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'Nama Lain',
            'email' => 'tidakcocok@luma.test',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia54321',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'tidakcocok@luma.test']);
    }

    public function test_email_dinormalkan_menjadi_huruf_kecil(): void
    {
        $this->post(route('register'), [
            'name' => 'Huruf Besar',
            'email' => 'BESAR@LUMA.TEST',
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'besar@luma.test']);
    }
}
