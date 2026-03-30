<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_a_token_and_forces_user_role(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Portfolio User',
            'email' => 'portfolio@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.role', 'user');

        $this->assertIsString($response->json('data.token'));
        $this->assertDatabaseHas('users', [
            'email' => 'portfolio@example.com',
            'role' => 'user',
        ]);
    }

    public function test_login_returns_a_new_api_token(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'login@example.com');

        $this->assertIsString($response->json('data.token'));
        $this->assertNotNull($user->fresh()->getAttribute('api_token'));
    }
}
