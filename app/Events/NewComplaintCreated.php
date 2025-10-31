<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewComplaintCreated implements ShouldBroadcast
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
            'type' => 'new_complaint',
            'complaint_id' => $this->complaint->id,
            'subject' => $this->complaint->subject,
            'status' => $this->complaint->status,
            'user_name' => $this->complaint->user->name ?? 'Utilisateur inconnu',
            'created_at' => $this->complaint->created_at->toISOString(),
            'message' => 'Nouvelle réclamation reçue'
        ];
    }

    public function broadcastAs()
    {
        return 'new_complaint';
    }
}

