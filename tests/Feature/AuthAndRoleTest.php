<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_can_register_and_role_is_forced_to_player(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // Attempted privilege escalation must be ignored
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => User::ROLE_PLAYER,
        ]);
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_player_cannot_access_admin_routes(): void
    {
        $player = User::factory()->create();

        $this->actingAs($player)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($player)
            ->get(route('admin.fields.index'))
            ->assertForbidden();

        $this->actingAs($player)
            ->get(route('admin.schedules.index'))
            ->assertForbidden();

        $this->actingAs($player)
            ->get(route('admin.reservations.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_player_only_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('reservations.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get(route('reservations.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_user_can_logout(): void
    {
        $player = User::factory()->create();

        $this->actingAs($player)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
