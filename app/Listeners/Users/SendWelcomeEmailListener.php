<?php

namespace App\Listeners\Users;

use App\Infrastructure\Notifications\Users\UserWelcomeNotification;
use App\Infrastructure\Events\Users\UserCreated;

class SendWelcomeEmailListener
{
    public function handle(UserCreated $event): void
    {
        $userModel = $event->user->toModel();
        $userModel->notify(new UserWelcomeNotification($event->user));
    }
}
