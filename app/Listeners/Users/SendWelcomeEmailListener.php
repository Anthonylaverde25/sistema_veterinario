<?php

namespace App\Listeners\Users;

use App\Infrastructure\Events\Users\UserCreated;
use App\Infrastructure\Notifications\Users\UserWelcomeNotification;
use App\Infrastructure\Persistence\Eloquent\Repositories\UserRepository;

class SendWelcomeEmailListener
{
    public function __construct(
        private readonly UserRepository $repository
    ) {}

    public function handle(UserCreated $event): void
    {
        $userModel = $this->repository->toModel($event->user);
        $userModel->notify(new UserWelcomeNotification($event->user));
    }
}
