<?php

namespace App\Application\Users\UseCases\Actions;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Events\Users\UserUpdated;

class ActivateUserAction
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $userId): User
    {
        $user = $this->repository->findByIdOrFail($userId);
        $activatedUser = $user->activate();
        $updatedUser = $this->repository->update($activatedUser);

        event(new UserUpdated($updatedUser, $user));

        return $updatedUser;
    }
}
