<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TypingEvent implements ShouldBroadcast
{
    public $roomId;
    public $user;

    public function __construct($roomId, $user) {
        $this->roomId = $roomId;
        $this->user = $user;
    }

    public function broadcastOn() {
        return [
            new PrivateChannel('private-chat.'.$this->roomId),
            new PresenceChannel('presence-chat.'.$this->roomId),
        ];
    }
}
