<?php

namespace App\Events\Companies;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DefaultContactChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $companyId;

    public $contactId;

    /**
     * Create a new event instance.
     */
    public function __construct($companyId, $contactId)
    {
        $this->companyId = $companyId;
        $this->contactId = $contactId;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
