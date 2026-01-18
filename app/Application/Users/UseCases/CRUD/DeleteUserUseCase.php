<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Events\Users\UserDeleted;

class DeleteUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $id): void
    {
        $this->repository->findByIdOrFail($id);
        $this->repository->delete($id);

        event(new UserDeleted($id));
    }
}
