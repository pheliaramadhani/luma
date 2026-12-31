<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_dapat_melihat_daftar_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create(['name' => 'Budi Santoso']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manage Users')
            ->assertSee('Budi Santoso');
    }

    public function test_pencarian_pengguna_berfungsi(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@luma.test']);
        User::factory()->create(['name' => 'Citra Dewi', 'email' => 'citra@luma.test']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Citra Dewi');
    }

    public function test_administrator_dapat_menangguhkan_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create();

        $response = $this->actingAs($admin)->patch(route('admin.users.status', $target), [
            'status' => 'suspended',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $this->assertSame('suspended', $target->fresh()->status->value);
    }

    public function test_administrator_dapat_mengaktifkan_kembali_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->suspended()->create();

        $this->actingAs($admin)->patch(route('admin.users.status', $target), [
            'status' => 'active',
        ])->assertSessionHas('status');

        $this->assertSame('active', $target->fresh()->status->value);
    }

    public function test_administrator_tidak_dapat_mengubah_status_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->patch(route('admin.users.status', $admin), [
            'status' => 'suspended',
        ]);

        $response->assertSessionHas('error');
        $this->assertSame('active', $admin->fresh()->status->value);
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create();

        $response = $this->actingAs($admin)->from(route('admin.users.index'))->patch(route('admin.users.status', $target), [
            'status' => 'hilang',
        ]);

        $response->assertSessionHasErrors('status');
        $this->assertSame('active', $target->fresh()->status->value);
    }
}
