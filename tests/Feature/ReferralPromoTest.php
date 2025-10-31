<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\MenuItem;
use App\Models\User;

class ReferralPromoTest extends TestCase
{
    use RefreshDatabase;

    public function test_referral_rewards_and_loyalty_points()
    {
        // Create referrer with initial points
        $referrer = User::factory()->create(['loyalty_points' => 0]);
        $referrer->referral_code = 'REFPROMO';
        $referrer->save();

        // Create referred user and use the referral code
        $referred = User::factory()->create();

        $this->actingAs($referred, 'sanctum')
            ->postJson('/api/referral/use', ['code' => 'REFPROMO'])
            ->assertStatus(200);

        // Add a menu item and place order as the referred user
        $menu = MenuItem::factory()->create(['price' => 1200]);

        $this->actingAs($referred, 'sanctum')
            ->postJson('/api/cart/add', ['menu_item_id' => $menu->id, 'quantity' => 1])
            ->assertStatus(201);

        $this->actingAs($referred, 'sanctum')
            ->postJson('/api/order')
            ->assertStatus(201);

        // Referral record should exist and be rewarded
        $this->assertDatabaseHas('referrals', [
            'referrer_id' => $referrer->id,
            'referred_id' => $referred->id,
            'status' => 'récompensé'
        ]);

        // Referrer's loyalty points should have increased
        $referrer->refresh();
        $this->assertGreaterThan(0, $referrer->loyalty_points);
    }

    public function test_promotion_creation_presence()
    {
        // Ensure admin role exists and create an admin user
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $payload = [
            'nom_promotion' => 'PROMO_TEST',
            'type' => 'discount',
            'description' => 'Promo pour test',
            'date_debut' => now()->toDateString(),
            'date_fin' => now()->addDays(5)->toDateString(),
        ];

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/promotions', $payload)
            ->assertStatus(201);

        $this->assertDatabaseHas('promotions', ['nom_promotion' => 'PROMO_TEST']);
    }

    public function test_apply_promo_code_on_order()
    {
        // Create a promotion with a code and discount
        $promo = \App\Models\Promotion::create([
            'nom_promotion' => 'PROMO_APPLY',
            'description' => 'Remise fixe',
            'date_debut' => now()->subDay()->toDateString(),
            'date_fin' => now()->addDay()->toDateString(),
            'code' => 'APPLY50',
            'discount_amount' => 0.50, // small discount for test (currency assumed decimal)
        ]);

        $user = User::factory()->create();
        $menu = MenuItem::factory()->create(['price' => 10]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/cart/add', ['menu_item_id' => $menu->id, 'quantity' => 1])
            ->assertStatus(201);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/order', ['promo_code' => 'APPLY50'])
            ->assertStatus(201);

        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'promo_code' => 'APPLY50']);
    }
}
