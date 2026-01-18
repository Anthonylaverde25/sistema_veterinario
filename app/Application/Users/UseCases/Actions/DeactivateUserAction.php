<?php

namespace App\Application\Users\UseCases\Actions;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Events\Users\UserUpdated;

class DeactivateUserAction
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $userId): User
    {
        $user = $this->repository->findByIdOrFail($userId);
        $deactivatedUser = $user->deactivate();
        $updatedUser = $this->repository->update($deactivatedUser);

        event(new UserUpdated($updatedUser, $user));

        return $updatedUser;
    }
}
