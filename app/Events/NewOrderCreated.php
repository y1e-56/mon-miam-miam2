<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewOrderCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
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
            'type' => 'new_order',
            'order_id' => $this->order->id,
            'user_name' => $this->order->user->name ?? 'Utilisateur inconnu',
            'total_amount' => $this->order->total_amount,
            'status' => $this->order->status,
            'created_at' => $this->order->created_at->toISOString(),
            'items_count' => $this->order->items->count() ?? 0,
            'message' => 'Nouvelle commande reçue'
        ];
    }

    public function broadcastAs()
    {
        return 'new_order';
    }
}
