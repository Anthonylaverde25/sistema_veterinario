<?php

namespace App\Listeners\Users;

use App\Infrastructure\Events\Users\UserCreated;
use App\Infrastructure\Events\Users\UserUpdated;
use Illuminate\Support\Facades\Log;

class LogUserActivityListener
{
    public function handle(UserCreated|UserUpdated $event): void
    {
        $action = $event instanceof UserCreated ? 'created' : 'updated';
        
        Log::info("User {$action}", [
            'user_id' => $event->user->getId(),
            'email' => $event->user->getEmail(),
            'action' => $action,
        ]);
    }
}
