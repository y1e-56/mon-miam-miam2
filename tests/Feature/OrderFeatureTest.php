<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\MenuItem;
use App\Models\Cart;

class OrderFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_place_order_awards_loyalty_points()
    {
        $user = User::factory()->create(['loyalty_points' => 0]);
        $menuItem = MenuItem::factory()->create(['price' => 2000]);

        // Add to cart
        $this->actingAs($user, 'sanctum')->postJson('/api/cart/add', [
            'menu_item_id' => $menuItem->id,
            'quantity' => 1,
        ])->assertStatus(201);

        $resp = $this->actingAs($user, 'sanctum')->postJson('/api/order');
        $resp->assertStatus(201);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'loyalty_points' => 2]);
    }

    public function test_referral_reward_on_first_order()
    {
        $referrer = User::factory()->create();
        $referrer->referral_code = 'REFTEST1';
        $referrer->save();

        $filleul = User::factory()->create();

        $this->actingAs($filleul, 'sanctum')->postJson('/api/referral/use', ['code' => 'REFTEST1'])->assertStatus(200);

        $menuItem = MenuItem::factory()->create(['price' => 1000]);
        $this->actingAs($filleul, 'sanctum')->postJson('/api/cart/add', ['menu_item_id' => $menuItem->id, 'quantity' => 1]);
        $this->actingAs($filleul, 'sanctum')->postJson('/api/order');

        $this->assertDatabaseHas('referrals', ['referrer_id' => $referrer->id, 'referred_id' => $filleul->id, 'status' => 'récompensé']);
    }
}
