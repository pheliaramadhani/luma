<?php

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_dapat_memperbarui_nama_dan_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@luma.test',
        ]);

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@luma.test',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('status');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@luma.test', $user->email);
    }

    public function test_peran_dan_status_tidak_dapat_diubah_dari_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'admin',
            'status' => 'suspended',
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame(Role::User, $user->role);
        $this->assertSame(AccountStatus::Active, $user->status);
    }

    public function test_email_profil_harus_unik(): void
    {
        User::factory()->create(['email' => 'sudah@luma.test']);
        $user = User::factory()->create(['email' => 'milik@luma.test']);

        $response = $this->actingAs($user)->from(route('profile.edit'))->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => 'sudah@luma.test',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertSame('milik@luma.test', $user->fresh()->email);
    }

    public function test_pengguna_dapat_mengganti_kata_sandi(): void
    {
        $user = User::factory()->create(['password' => 'rahasia12345']);

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'rahasia12345',
            'password' => 'sandiBaru12345',
            'password_confirmation' => 'sandiBaru12345',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('status');
        $this->assertTrue(Hash::check('sandiBaru12345', $user->fresh()->password));
    }

    public function test_kata_sandi_saat_ini_harus_benar(): void
    {
        $user = User::factory()->create(['password' => 'rahasia12345']);

        $response = $this->actingAs($user)->from(route('profile.edit'))->put(route('profile.password'), [
            'current_password' => 'salah-sekali',
            'password' => 'sandiBaru12345',
            'password_confirmation' => 'sandiBaru12345',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('rahasia12345', $user->fresh()->password));
    }

    public function test_kata_sandi_baru_harus_memenuhi_aturan(): void
    {
        $user = User::factory()->create(['password' => 'rahasia12345']);

        $response = $this->actingAs($user)->from(route('profile.edit'))->put(route('profile.password'), [
            'current_password' => 'rahasia12345',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('rahasia12345', $user->fresh()->password));
    }
}
