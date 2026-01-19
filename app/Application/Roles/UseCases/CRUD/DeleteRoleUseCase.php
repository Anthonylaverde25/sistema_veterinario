<?php

namespace App\Application\Roles\UseCases\CRUD;

use App\Domain\Interfaces\Roles\RoleRepositoryInterface;

class DeleteRoleUseCase
{
    public function __construct(
        private readonly RoleRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        // First check if role exists
        $this->repository->findByIdOrFail($id);

        return $this->repository->delete($id);
    }
}
