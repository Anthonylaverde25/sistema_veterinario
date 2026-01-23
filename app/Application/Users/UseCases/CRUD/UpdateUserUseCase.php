<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Entities\Users\User;
use App\Domain\Entities\Users\DTOs\UpdateUserData;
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
        $existingUser = $this->repository->show($id);

        $userData = UpdateUserData::fromArray($id, $data);
        
        $updatedUser = $this->updateEntity($existingUser, $userData);

        $savedUser = $this->repository->update($updatedUser);

        event(new UserUpdated($savedUser, $existingUser));

        return $savedUser;
    }

    private function updateEntity(User $existingUser, UpdateUserData $userData): User
    {
        // Combinar valores: si viene en userData, usar ese; si no, conservar el existente
        $name = $userData->name ?? $existingUser->getName();
        $lastName = $userData->lastName ?? $existingUser->getLastName();
        $email = $userData->email ?? $existingUser->getEmail();
        $phone = $userData->phone ?? $existingUser->getPhone();
        $address = $userData->address ?? $existingUser->getAddress();
        $siglas = $userData->siglas ?? $existingUser->getSiglas();
        $color = $userData->color ?? $existingUser->getColor();
        $status = $userData->status ?? $existingUser->getStatus();
        // Si viene password nuevo, hashearlo; si no, mantener el existente (ya hasheado)
        $password = $userData->password ? Hash::make($userData->password) : $existingUser->getPassword();
        $observations = $userData->observations ?? $existingUser->getObservations();
        $emailVerifiedAt = $existingUser->getEmailVerifiedAt();
        $roleId = $userData->roleId ?? $existingUser->getRoleId();

        // Crear UpdateUserData con los valores combinados
        // El password ya está hasheado si se proporcionó uno nuevo
        $mergedData = new UpdateUserData(
            id: $existingUser->getId(),
            name: $name,
            lastName: $lastName,
            email: $email,
            phone: $phone,
            address: $address,
            siglas: $siglas,
            color: $color,
            password: $password, // Password ya hasheado o el existente
            observations: $observations,
            emailVerifiedAt: $emailVerifiedAt,
            roleId: $roleId,
            status: $status,
        );

        return User::update($existingUser->getId(), $mergedData);
    } 
}
