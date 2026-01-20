<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Domain\Entities\Users\DTOs\CreateUserData;
use App\Infrastructure\Events\Users\UserCreated;
use App\Domain\Entities\Users\User;

class CreateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(array $data): User
    {
        $user = $this->toEntity( CreateUserData::fromArray($data) );

        $savedUser = $this->repository->store($user);

        // Dispatch event
        event(new UserCreated($savedUser));

        return $savedUser;
    }

    private function toEntity(CreateUserData $userData): User
    {
        return new User(...$userData->toArray());
    }
}
