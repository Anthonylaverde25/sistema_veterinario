<?php

namespace App\Application\Users\UseCases\Actions;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Domain\Enums\UserStatus;
use App\Infrastructure\Events\Users\UserUpdated;
use Illuminate\Support\Facades\Hash;

class ChangePasswordAction
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $userId, string $newPassword): User
    {
        $user = $this->repository->show($userId);

        $updatedUser = $this->updateUser($user, $newPassword);

        $savedUser = $this->repository->update($updatedUser);

        event(new UserUpdated($savedUser, $user));

        return $savedUser;
    }

    private function updateUser(User $user, string $newPassword): User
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
            status: UserStatus::ACTIVE,
            password: Hash::make($newPassword),
            observations: $user->getObservations(),
            emailVerifiedAt: $user->getEmailVerifiedAt(),
            roleId: $user->getRoleId(),
        );
    }
}
