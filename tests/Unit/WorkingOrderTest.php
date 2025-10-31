<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WorkingOrderTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_an_order()
    {
        $user = User::factory()->create();

        $orderData = [
            'user_id' => $user->id,
            'total_amount' => 5000.00,
            'status' => 'en préparation',
            'payment_status' => 'pending'
        ];

        $order = Order::create($orderData);

        $this->assertInstanceOf(Order::class, $order);
        $this->assertEquals($user->id, $order->user_id);
        $this->assertEquals(5000.00, $order->total_amount);
        $this->assertEquals('en préparation', $order->status);
        $this->assertEquals('pending', $order->payment_status);
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $order->user);
        $this->assertEquals($user->id, $order->user->id);
    }

    /** @test */
    public function it_can_have_valid_statuses()
    {
        $validStatuses = ['en préparation', 'livré', 'annulé'];

        foreach ($validStatuses as $status) {
            $order = Order::factory()->create(['status' => $status]);
            $this->assertEquals($status, $order->status);
        }
    }

    /** @test */
    public function it_can_have_different_payment_statuses()
    {
        $paymentStatuses = ['pending', 'paid', 'failed', 'refunded'];

        foreach ($paymentStatuses as $paymentStatus) {
            $order = Order::factory()->create(['payment_status' => $paymentStatus]);
            $this->assertEquals($paymentStatus, $order->payment_status);
        }
    }

    /** @test */
    public function it_can_be_updated()
    {
        $order = Order::factory()->create(['status' => 'en préparation']);

        $order->update(['status' => 'livré']);

        $this->assertEquals('livré', $order->fresh()->status);
    }

    /** @test */
    public function it_can_have_rating_and_comment()
    {
        $order = Order::factory()->create([
            'rating' => 5,
            'comment' => 'Excellent service!'
        ]);

        $this->assertEquals(5, $order->rating);
        $this->assertEquals('Excellent service!', $order->comment);
    }

    /** @test */
    public function it_can_have_promo_code()
    {
        $order = Order::factory()->create([
            'promo_code' => 'WELCOME10',
            'discount_amount' => 500.00
        ]);

        $this->assertEquals('WELCOME10', $order->promo_code);
        $this->assertEquals(500.00, $order->discount_amount);
    }

    /** @test */
    public function it_can_be_delivered()
    {
        $order = Order::factory()->create(['status' => 'en préparation']);

        $order->update(['status' => 'livré']);

        $this->assertEquals('livré', $order->fresh()->status);
    }

    /** @test */
    public function it_can_be_cancelled()
    {
        $order = Order::factory()->create(['status' => 'en préparation']);

        $order->update(['status' => 'annulé']);

        $this->assertEquals('annulé', $order->fresh()->status);
    }

    /** @test */
    public function it_can_be_filtered_by_status()
    {
        Order::factory()->create(['status' => 'en préparation']);
        Order::factory()->create(['status' => 'livré']);
        Order::factory()->create(['status' => 'en préparation']);

        $preparingOrders = Order::where('status', 'en préparation')->get();

        $this->assertCount(2, $preparingOrders);
    }

    /** @test */
    public function it_can_be_filtered_by_user()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Order::factory()->create(['user_id' => $user1->id]);
        Order::factory()->create(['user_id' => $user2->id]);
        Order::factory()->create(['user_id' => $user1->id]);

        $user1Orders = Order::where('user_id', $user1->id)->get();

        $this->assertCount(2, $user1Orders);
    }

    /** @test */
    public function it_can_be_ordered_by_creation_date()
    {
        $order1 = Order::factory()->create(['created_at' => now()->subDays(2)]);
        $order2 = Order::factory()->create(['created_at' => now()->subDays(1)]);
        $order3 = Order::factory()->create(['created_at' => now()]);

        $recentOrders = Order::orderBy('created_at', 'desc')->get();

        $this->assertEquals($order3->id, $recentOrders->first()->id);
        $this->assertEquals($order1->id, $recentOrders->last()->id);
    }

    /** @test */
    public function it_has_required_fields()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        Order::create([
            'status' => 'en préparation'
            // user_id manquant - devrait échouer
        ]);
    }

    /** @test */
    public function it_can_be_created_with_factory()
    {
        $order = Order::factory()->create();

        $this->assertInstanceOf(Order::class, $order);
        $this->assertNotNull($order->user_id);
        $this->assertNotNull($order->total_amount);
        $this->assertNotNull($order->status);
    }

    /** @test */
    public function it_can_be_deleted()
    {
        $order = Order::factory()->create();
        $orderId = $order->id;

        $order->delete();

        $this->assertNull(Order::find($orderId));
    }

    /** @test */
    public function it_can_have_null_optional_fields()
    {
        $order = Order::factory()->create([
            'rating' => null,
            'comment' => null,
            'promo_code' => null,
            'discount_amount' => null,
            'delivered_at' => null
        ]);

        $this->assertNull($order->rating);
        $this->assertNull($order->comment);
        $this->assertNull($order->promo_code);
        $this->assertNull($order->discount_amount);
        $this->assertNull($order->delivered_at);
    }
}
