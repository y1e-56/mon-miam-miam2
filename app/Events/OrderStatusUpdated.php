<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;
    public $userId;

    public function __construct($order, $userId = null)
    {
        $this->order = $order;
        $this->userId = $userId ?? $order->user_id;
    }

    public function broadcastOn()
    {
        return [
            new Channel('orders'), // Canal public pour les employés/gérants
            new Channel('admin')   // Canal admin
        ];
    }

    public function broadcastWith()
    {
        return [
            'type' => 'order.status.updated',
            'order_id' => $this->order->id,
            'status' => $this->order->status,
            'payment_status' => $this->order->payment_status,
            'total_amount' => $this->order->total_amount ?? 0,
            'updated_at' => $this->order->updated_at->toISOString(),
            'message' => 'Statut de commande mis à jour'
        ];
    }

    public function broadcastAs()
    {
        return 'order.status.updated';
    }
}
