<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Order;
use App\Models\Payment;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_payment_via_api()
    {
        $order = Order::factory()->create(['total_amount' => 500]);

        $payload = [
            'order_id' => $order->id,
            'amount' => 500,
            'payment_method' => 'card',
            'payer_name' => 'Test payer',
            'status' => 'pending',
            'provider_reference' => 'REF123',
        ];

        $this->actingAs($order->user, 'sanctum')
            ->postJson('/api/payments', $payload)
            ->assertStatus(201)
            ->assertJsonStructure(['message', 'payment' => ['id','order_id','amount']]);

        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'provider_reference' => 'REF123']);
    }

    public function test_webhook_marks_order_paid()
    {
    $order = Order::factory()->create(['total_amount' => 1000, 'payment_status' => 'pending']);

        // Créer un paiement correspondant
        Payment::create([
            'order_id' => $order->id,
            'amount' => 1000,
            'payment_method' => 'test',
            'provider_reference' => 'WBREF123',
            'status' => 'pending',
        ]);

        $payload = [
            'order_id' => $order->id,
            'amount' => 1000,
            'status' => 'success',
            'cpm_trans_id' => 'WBREF123',
        ];

        $response = $this->postJson('/api/payments/webhook', $payload, ['X-PAYMENT-TOKEN' => env('PAYMENT_WEBHOOK_TOKEN', 'test_webhook_token')]);

        // Debug: afficher la réponse en cas d'erreur
        if ($response->status() !== 200) {
            dump('Response status:', $response->status());
            dump('Response content:', $response->content());
        }

        $response->assertStatus(200)->assertJson(['message' => 'Webhook processed']);

        $order->refresh();
        $this->assertEquals('success', $order->payment_status);

        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'provider_reference' => 'WBREF123']);
    }
}
