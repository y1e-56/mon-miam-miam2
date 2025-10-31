<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ComplaintStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $complaint;

    public function __construct($complaint)
    {
        $this->complaint = $complaint;
    }

    public function broadcastOn()
    {
        return [
            new Channel('complaints'), // Canal public pour les employés/gérants
            new Channel('admin')       // Canal admin
        ];
    }

    public function broadcastWith()
    {
        return [
            'type' => 'complaint.status.updated',
            'complaint_id' => $this->complaint->id,
            'status' => $this->complaint->status,
            'response' => $this->complaint->response ?? null,
            'updated_at' => $this->complaint->updated_at->toISOString(),
            'message' => 'Statut de réclamation mis à jour'
        ];
    }

    public function broadcastAs()
    {
        return 'complaint.status.updated';
    }
}

