<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MenuItemStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $menuItem;

    public function __construct($menuItem)
    {
        $this->menuItem = $menuItem;
    }

    public function broadcastOn()
    {
        return [
            new Channel('menu'),  // Canal public pour tous
            new Channel('admin')  // Canal admin
        ];
    }

    public function broadcastWith()
    {
        return [
            'type' => 'menu_item.status.updated',
            'menu_item_id' => $this->menuItem->id,
            'name' => $this->menuItem->name,
            'is_available' => $this->menuItem->is_available,
            'is_daily_special' => $this->menuItem->is_daily_special ?? false,
            'updated_at' => $this->menuItem->updated_at->toISOString(),
            'message' => 'Statut du plat mis à jour'
        ];
    }

    public function broadcastAs()
    {
        return 'menu_item.status.updated';
    }
}

