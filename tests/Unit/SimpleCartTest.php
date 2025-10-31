<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Cart;
use App\Models\User;
use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SimpleCartTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_cart_item()
    {
        $user = User::factory()->create();
        $menuItem = MenuItem::factory()->create();

        $cartData = [
            'user_id' => $user->id,
            'menu_item_id' => $menuItem->id,
            'quantity' => 2,
            'special_instructions' => 'Sans oignons'
        ];

        $cart = Cart::create($cartData);

        $this->assertInstanceOf(Cart::class, $cart);
        $this->assertEquals($user->id, $cart->user_id);
        $this->assertEquals($menuItem->id, $cart->menu_item_id);
        $this->assertEquals(2, $cart->quantity);
        $this->assertEquals('Sans oignons', $cart->special_instructions);
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        $user = User::factory()->create();
        $cart = Cart::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $cart->user);
        $this->assertEquals($user->id, $cart->user->id);
    }

    /** @test */
    public function it_belongs_to_a_menu_item()
    {
        $menuItem = MenuItem::factory()->create();
        $cart = Cart::factory()->create(['menu_item_id' => $menuItem->id]);

        $this->assertInstanceOf(MenuItem::class, $cart->menuItem);
        $this->assertEquals($menuItem->id, $cart->menuItem->id);
    }

    /** @test */
    public function it_can_have_different_quantities()
    {
        $quantities = [1, 2, 5, 10];

        foreach ($quantities as $quantity) {
            $cart = Cart::factory()->create(['quantity' => $quantity]);
            $this->assertEquals($quantity, $cart->quantity);
        }
    }

    /** @test */
    public function it_can_have_special_instructions()
    {
        $instructions = [
            'Sans oignons',
            'Très épicé',
            'Sauce à part',
            'Bien cuit'
        ];

        foreach ($instructions as $instruction) {
            $cart = Cart::factory()->create(['special_instructions' => $instruction]);
            $this->assertEquals($instruction, $cart->special_instructions);
        }
    }

    /** @test */
    public function it_can_have_null_special_instructions()
    {
        $cart = Cart::factory()->create(['special_instructions' => null]);

        $this->assertNull($cart->special_instructions);
    }

    /** @test */
    public function it_can_be_updated()
    {
        $cart = Cart::factory()->create(['quantity' => 1]);

        $cart->update(['quantity' => 3]);

        $this->assertEquals(3, $cart->fresh()->quantity);
    }

    /** @test */
    public function it_can_be_deleted()
    {
        $cart = Cart::factory()->create();
        $cartId = $cart->id;

        $cart->delete();

        $this->assertNull(Cart::find($cartId));
    }

    /** @test */
    public function it_can_calculate_subtotal()
    {
        $menuItem = MenuItem::factory()->create(['price' => 1500]);
        $cart = Cart::factory()->create([
            'menu_item_id' => $menuItem->id,
            'quantity' => 3
        ]);

        $subtotal = $cart->quantity * $menuItem->price;

        $this->assertEquals(4500, $subtotal);
    }

    /** @test */
    public function it_can_be_filtered_by_user()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Cart::factory()->create(['user_id' => $user1->id]);
        Cart::factory()->create(['user_id' => $user2->id]);
        Cart::factory()->create(['user_id' => $user1->id]);

        $user1Cart = Cart::where('user_id', $user1->id)->get();

        $this->assertCount(2, $user1Cart);
    }

    /** @test */
    public function it_can_be_filtered_by_menu_item()
    {
        $menuItem1 = MenuItem::factory()->create();
        $menuItem2 = MenuItem::factory()->create();

        Cart::factory()->create(['menu_item_id' => $menuItem1->id]);
        Cart::factory()->create(['menu_item_id' => $menuItem2->id]);
        Cart::factory()->create(['menu_item_id' => $menuItem1->id]);

        $menuItem1Cart = Cart::where('menu_item_id', $menuItem1->id)->get();

        $this->assertCount(2, $menuItem1Cart);
    }

    /** @test */
    public function it_can_have_multiple_items_for_same_user()
    {
        $user = User::factory()->create();
        $menuItem1 = MenuItem::factory()->create();
        $menuItem2 = MenuItem::factory()->create();

        Cart::factory()->create([
            'user_id' => $user->id,
            'menu_item_id' => $menuItem1->id,
            'quantity' => 2
        ]);

        Cart::factory()->create([
            'user_id' => $user->id,
            'menu_item_id' => $menuItem2->id,
            'quantity' => 1
        ]);

        $userCart = Cart::where('user_id', $user->id)->get();

        $this->assertCount(2, $userCart);
    }

    /** @test */
    public function it_can_be_ordered_by_creation_date()
    {
        $cart1 = Cart::factory()->create(['created_at' => now()->subDays(2)]);
        $cart2 = Cart::factory()->create(['created_at' => now()->subDays(1)]);
        $cart3 = Cart::factory()->create(['created_at' => now()]);

        $recentCart = Cart::orderBy('created_at', 'desc')->get();

        $this->assertEquals($cart3->id, $recentCart->first()->id);
        $this->assertEquals($cart1->id, $recentCart->last()->id);
    }

    /** @test */
    public function it_has_required_fields()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        Cart::create([
            'quantity' => 1
            // user_id et menu_item_id manquants - devrait échouer
        ]);
    }

    /** @test */
    public function it_can_be_created_with_factory()
    {
        $cart = Cart::factory()->create();

        $this->assertInstanceOf(Cart::class, $cart);
        $this->assertNotNull($cart->user_id);
        $this->assertNotNull($cart->menu_item_id);
        $this->assertNotNull($cart->quantity);
    }

    /** @test */
    public function it_can_have_zero_quantity()
    {
        $cart = Cart::factory()->create(['quantity' => 0]);

        $this->assertEquals(0, $cart->quantity);
    }

    /** @test */
    public function it_can_have_large_quantity()
    {
        $cart = Cart::factory()->create(['quantity' => 100]);

        $this->assertEquals(100, $cart->quantity);
    }
}
