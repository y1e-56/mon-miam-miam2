<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TopClientsUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $period;

    public function __construct($period = 'month')
    {
        $this->period = $period;
    }

    public function broadcastOn()
    {
        return [
            new Channel('top-clients'), // Canal public pour tous
            new Channel('admin')        // Canal admin
        ];
    }

    public function broadcastWith()
    {
        return [
            'type' => 'top_clients.updated',
            'period' => $this->period,
            'message' => 'Classement des meilleurs clients mis à jour'
        ];
    }

    public function broadcastAs()
    {
        return 'top_clients.updated';
    }
}
