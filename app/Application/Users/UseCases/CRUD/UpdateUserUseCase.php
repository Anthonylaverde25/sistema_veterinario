<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Events\Users\UserUpdated;
use Illuminate\Support\Facades\Hash;

class UpdateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $id, array $data): User
    {
        $existingUser = $this->repository->findByIdOrFail($id);
        
        $updatedUser = $this->updateEntity($existingUser, $data);

        $savedUser = $this->repository->update($updatedUser);

        event(new UserUpdated($savedUser, $existingUser));

        return $savedUser;
    }

    public function updateEntity(User $existingUser, array $data): User
    {
        return new User(
            id: $existingUser->getId(),
            name: $data['name'] ?? $existingUser->getName(),
            lastName: $data['last_name'] ?? $existingUser->getLastName(),
            email: $data['email'] ?? $existingUser->getEmail(),
            phone: $data['phone'] ?? $existingUser->getPhone(),
            address: $data['address'] ?? $existingUser->getAddress(),
            siglas: $data['siglas'] ?? $existingUser->getSiglas(),
            color: $data['color'] ?? $existingUser->getColor(),
            status: $existingUser->getStatus(),
            password: isset($data['password']) ? Hash::make($data['password']) : $existingUser->getPassword(),
            observations: $data['observations'] ?? $existingUser->getObservations(),
            emailVerifiedAt: $existingUser->getEmailVerifiedAt(),
        );
    }
}
