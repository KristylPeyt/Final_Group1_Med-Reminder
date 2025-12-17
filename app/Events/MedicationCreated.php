<?php

namespace App\Events;

use App\Models\Medication;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class MedicationCreated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $medication;

    /**
     * Create a new event instance.
     */
    public function __construct(Medication $medication)
    {
        // Load user relation to include user info in broadcast
        $this->medication = $medication->load('user');
    }

    /**
     * The channel the event should broadcast on.
     */
    public function broadcastOn(): Channel
    {
        return new Channel('admin-medications');
    }

    /**
     * Optional: custom event name
     */
    public function broadcastAs(): string
    {
        return 'medication.created';
    }
}
