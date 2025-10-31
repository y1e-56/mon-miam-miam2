<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\MenuItem;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_and_get_menus()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Smoke',
            'email' => 'smoke@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(201)->assertJsonStructure(['user', 'token']);

        $this->getJson('/api/menus')->assertStatus(200);
    }

    public function test_order_flow_from_cart()
    {
        $user = User::factory()->create();
        $menu = MenuItem::factory()->create(['price' => 1500]);

        $this->actingAs($user, 'sanctum')->postJson('/api/cart/add', [
            'menu_item_id' => $menu->id,
            'quantity' => 1,
        ])->assertStatus(201);

        $this->actingAs($user, 'sanctum')->postJson('/api/order')->assertStatus(201);

        $this->assertDatabaseHas('orders', ['user_id' => $user->id]);
    }

    public function test_referral_reward_flow()
    {
        $referrer = User::factory()->create();
        $referrer->referral_code = 'REFSMOKE';
        $referrer->save();

        $filleul = User::factory()->create();

        $this->actingAs($filleul, 'sanctum')->postJson('/api/referral/use', ['code' => 'REFSMOKE'])->assertStatus(200);

        $menu = MenuItem::factory()->create(['price' => 1000]);
        $this->actingAs($filleul, 'sanctum')->postJson('/api/cart/add', ['menu_item_id' => $menu->id, 'quantity' => 1]);
        $this->actingAs($filleul, 'sanctum')->postJson('/api/order')->assertStatus(201);

        $this->assertDatabaseHas('referrals', ['referrer_id' => $referrer->id, 'referred_id' => $filleul->id, 'status' => 'récompensé']);
    }

    public function test_admin_can_create_promotion()
    {
        $admin = User::factory()->create();
        // Ensure the 'admin' role exists in the permission tables for the test
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin->assignRole('admin');

        $this->actingAs($admin, 'sanctum')->postJson('/api/promotions', [
            'nom_promotion' => 'PromoSmoke',
            'type' => 'discount',
            'description' => 'promo test',
            'date_debut' => now()->toDateString(),
            'date_fin' => now()->addDays(7)->toDateString(),
        ])->assertStatus(201);

        $this->assertDatabaseHas('promotions', ['nom_promotion' => 'PromoSmoke']);
    }
}
