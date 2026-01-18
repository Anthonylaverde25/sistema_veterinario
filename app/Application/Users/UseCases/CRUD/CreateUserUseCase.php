<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Entities\Users\User;
use App\Domain\Enums\UserStatus;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Events\Users\UserCreated;
use Illuminate\Support\Facades\Hash;

class CreateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(array $data): User
    {
        $user = $this->toEntity($data);

        $savedUser = $this->repository->save($user);

        // Dispatch event
        event(new UserCreated($savedUser));

        return $savedUser;
    }

    public function toEntity(array $data): User
    {
        return new User(
            id: null,
            name: $data['name'],
            lastName: $data['last_name'] ?? null,
            email: $data['email'],
            phone: $data['phone'] ?? null,
            address: $data['address'] ?? null,
            siglas: $data['siglas'] ?? 'AAA',
            color: $data['color'] ?? '#000000',
            status: UserStatus::CHANGE_PASSWORD,
            password: Hash::make($data['password']),
            observations: $data['observations'] ?? null,
        );
    }
}
