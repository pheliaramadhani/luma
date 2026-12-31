<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_dapat_membuka_halaman_pengaturan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('settings.index'))->assertOk()->assertSee('Settings');
    }

    public function test_tamu_dan_admin_tidak_dapat_membuka_pengaturan(): void
    {
        $this->get(route('settings.index'))->assertRedirect(route('login'));

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('settings.index'))->assertRedirect(route('admin.dashboard'));
    }
}
