<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $receiverId; 

    /**
     * Create a new event instance.
     * * @param string $message The notification content
     * @param int $receiverId The ID of the user who should receive this notification
     */
    public function __construct($message, $receiverId) 
    {
        $this->message = $message;
        $this->receiverId = $receiverId;
    }

    /**
     * Get the channels the event should broadcast on.
     * * @return \Illuminate\Broadcasting\Channel
     */
    public function broadcastOn()
    {
        return new Channel('social-hub-channel');
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs()
    {
        return 'new-notification';
    }

    /**
     * Get the data to broadcast.
     * * @return array
     */
    public function broadcastWith()
    {
        return [
            'message' => $this->message,
            'sender_id' => auth()->id(), 
            'receiver_id' => $this->receiverId,
        ];
    }
}