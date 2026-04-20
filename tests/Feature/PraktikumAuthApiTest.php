<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PraktikumAuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_generates_jwt_and_profile_requires_bearer_token(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin.praktikum@example.com',
            'password' => Hash::make('Admin12345!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => $admin->email,
            'password' => 'Admin12345!',
        ]);

        $loginResponse
            ->assertOk()
            ->assertJsonPath('user.email', $admin->email)
            ->assertJsonPath('user.role', User::ROLE_ADMIN)
            ->assertJsonStructure([
                'token' => [
                    'access_token',
                    'token_type',
                    'expires_in',
                    'expires_at',
                ],
            ]);

        $token = $loginResponse->json('token.access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('user.email', $admin->email);
    }

    public function test_role_middleware_rejects_customer_from_admin_route(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer.praktikum@example.com',
            'password' => Hash::make('Customer123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => $customer->email,
            'password' => 'Customer123!',
        ]);

        $token = $loginResponse->json('token.access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/admin')
            ->assertForbidden()
            ->assertJsonPath('your_role', User::ROLE_CUSTOMER);
    }

    public function test_invalid_token_is_rejected(): void
    {
        $this->withHeader('Authorization', 'Bearer token-rusak')
            ->getJson('/api/profile')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Token tidak valid.');
    }

    public function test_admin_jwt_can_create_admin_web_session(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin.session@example.com',
            'password' => Hash::make('Admin12345!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $token = $this->postJson('/api/auth/login', [
            'email' => $admin->email,
            'password' => 'Admin12345!',
        ])->json('token.access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/admin/session')
            ->assertOk()
            ->assertJsonPath('redirect_url', route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_jwt_cannot_create_admin_web_session(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer.session@example.com',
            'password' => Hash::make('Customer123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $token = $this->postJson('/api/auth/login', [
            'email' => $customer->email,
            'password' => 'Customer123!',
        ])->json('token.access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/admin/session')
            ->assertForbidden();

        $this->assertGuest();
    }
}
