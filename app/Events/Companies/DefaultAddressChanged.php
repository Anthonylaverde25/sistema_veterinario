<?php

namespace App\Events\Companies;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DefaultAddressChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $companyId;

    public $addressId;

    /**
     * Create a new event instance.
     */
    public function __construct($companyId, $addressId)
    {
        $this->companyId = $companyId;
        $this->addressId = $addressId;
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
