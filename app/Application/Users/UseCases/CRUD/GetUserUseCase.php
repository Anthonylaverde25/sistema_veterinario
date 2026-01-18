<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;

class GetUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $id): User
    {
        return $this->repository->findByIdOrFail($id);
    }
}
