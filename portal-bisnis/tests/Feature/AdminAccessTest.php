<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_receives_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'Pengguna Baru',
                'email' => 'baru@stb-portal.ac.id',
                'role' => User::ROLE_ADMIN,
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk();
    }

    public function test_guest_is_redirected_to_login_from_user_management(): void
    {
        $this->get(route('admin.users.index'))
            ->assertRedirect(route('login'));
    }
}
