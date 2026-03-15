<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Entities\Users\DTOs\CreateUserData;
use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Events\Users\UserCreated;

class CreateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(array $data): User
    {
        $user = User::create(CreateUserData::fromArray($data));

        $savedUser = $this->repository->store($user);

        // Dispatch event
        event(new UserCreated($savedUser));

        return $savedUser;
    }
}
