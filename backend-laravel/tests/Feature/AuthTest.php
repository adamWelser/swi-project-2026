<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_user_can_authenticate(): void
    {
        User::create([
            'name' => 'John',
            'email' => 'john@example.com',
            'password' => 'secret',
            'role' => UserRole::USER,
            'status' => UserStatus::ACTIVE,
        ]);

        $response = $this->postJson('/api/v1/auth/authenticate', [
            'email' => 'john@example.com',
            'password' => 'secret',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['access_token', 'user' => ['uid', 'email', 'role', 'status']])
            ->assertJsonPath('user.email', 'john@example.com')
            ->assertJsonPath('user.status', 'ACTIVE');
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::create([
            'name' => 'John',
            'email' => 'john@example.com',
            'password' => 'secret',
            'role' => UserRole::USER,
            'status' => UserStatus::ACTIVE,
        ]);

        $response = $this->postJson('/api/v1/auth/authenticate', [
            'email' => 'john@example.com',
            'password' => 'wrong',
        ]);

        $response->assertStatus(401);
    }

    public function test_pending_user_cannot_authenticate(): void
    {
        User::create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'secret',
            'role' => UserRole::USER,
            'status' => UserStatus::PENDING,
        ]);

        $response = $this->postJson('/api/v1/auth/authenticate', [
            'email' => 'alice@example.com',
            'password' => 'secret',
        ]);

        $response->assertStatus(403);
    }

    public function test_registration_creates_pending_user(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'New Guy',
            'email' => 'new@example.com',
            'password' => 'secret',
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Registrace uživatele proběhla úspěšně. Čeká se na schválení administrátorem.');

        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
            'status' => 'PENDING',
        ]);
    }
}
