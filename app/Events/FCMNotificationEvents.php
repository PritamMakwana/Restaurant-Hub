<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FCMNotificationEvents
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user = null;
    public $message = null;
    public $messageBody = null;
    public $data = [];

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user, $message = null, $messageBody = null, $data = [])
    {
        $this->user = $user;
        $this->message = $message;
        $this->messageBody = $messageBody;
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
