<?php

namespace App\Listeners\Users;

use App\Infrastructure\Events\Users\UserCreated;
use App\Infrastructure\Notifications\Users\UserWelcomeNotification;

class SendWelcomeEmailListener
{
    public function handle(UserCreated $event): void
    {
        $userModel = $event->user->toModel();
        $userModel->notify(new UserWelcomeNotification($event->user));
    }
}
