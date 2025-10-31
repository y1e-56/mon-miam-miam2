<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $payment;
    public $userId;

    public function __construct($payment, $userId = null)
    {
        $this->payment = $payment;
        $this->userId = $userId ?? $payment->order->user_id;
    }

    public function broadcastOn()
    {
        return [
            new PrivateChannel('user.' . $this->userId),
            new Channel('payments') // Canal public pour les employés/gérants
        ];
    }

    public function broadcastWith()
    {
        return [
            'payment_id' => $this->payment->id,
            'order_id' => $this->payment->order_id,
            'status' => $this->payment->status,
            'amount' => $this->payment->amount,
            'updated_at' => $this->payment->updated_at->toISOString(),
            'message' => 'Statut de paiement mis à jour'
        ];
    }

    public function broadcastAs()
    {
        return 'payment.status.updated';
    }
}
