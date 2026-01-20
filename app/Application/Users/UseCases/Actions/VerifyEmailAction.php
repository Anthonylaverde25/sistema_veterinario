<?php

namespace App\Application\Users\UseCases\Actions;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Events\Users\UserUpdated;

class VerifyEmailAction
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $userId): User
    {
        $user = $this->repository->show($userId);
        $verifiedUser = $this->updateUser($user);

        $savedUser = $this->repository->update($verifiedUser);

        event(new UserUpdated($savedUser, $user));

        return $savedUser;
    }

    private function updateUser(User $user): User
    {
        return new User(
            id: $user->getId(),
            name: $user->getName(),
            lastName: $user->getLastName(),
            email: $user->getEmail(),
            phone: $user->getPhone(),
            address: $user->getAddress(),
            siglas: $user->getSiglas(),
            color: $user->getColor(),
            status: $user->getStatus(),
            password: $user->getPassword(),
            observations: $user->getObservations(),
            emailVerifiedAt: now()->toDateTimeString(),
            roleId: $user->getRoleId(),
        );
    }
}
