<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_melihat_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Academic workspace')
            ->assertSee('Login');
    }

    public function test_pengguna_diarahkan_ke_dasbornya(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_administrator_diarahkan_ke_dasbor_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
    }
}
