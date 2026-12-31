<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_tidak_dapat_membuka_area_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($user)
            ->get(route('admin.users.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_pengguna_tidak_dapat_mengubah_status_akun(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create(['status' => 'active']);

        $this->actingAs($user)
            ->patch(route('admin.users.status', $target), ['status' => 'suspended'])
            ->assertRedirect(route('dashboard'));

        $this->assertSame('active', $target->fresh()->status->value);
    }

    public function test_administrator_tidak_dapat_membuka_dasbor_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');
    }

    public function test_administrator_dapat_membuka_dasbor_admin(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(2)->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Administrator Dashboard')
            ->assertSee('Manage users');
    }

    public function test_administrator_dapat_membuka_halaman_profil(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Profile &amp; Security', false);
    }

    public function test_tamu_tidak_dapat_membuka_halaman_profil(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }
}
