<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;

class RegisterTokenAndPromotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_token_and_authenticated_route_access()
    {
        $payload = [
            'name' => 'Charlie',
            'email' => 'charlie@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $res = $this->postJson('/api/register', $payload);
        $res->assertStatus(201);
        $res->assertJsonStructure(['user', 'token']);

        $token = $res->json('token');

        $authRes = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/user');

        $authRes->assertStatus(200);
    }

    public function test_only_admin_can_create_promotion()
    {
        // create role
        Role::create(['name' => 'admin']);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $payload = [
            'nom_promotion' => 'Promo X',
            'type' => 'discount',
            'description' => 'Desc',
            'date_debut' => now()->toDateTimeString(),
            'date_fin' => now()->addDays(7)->toDateTimeString(),
        ];

        $res = $this->actingAs($admin, 'sanctum')->postJson('/api/promotions', $payload);
        $res->assertStatus(201);
    }
}
