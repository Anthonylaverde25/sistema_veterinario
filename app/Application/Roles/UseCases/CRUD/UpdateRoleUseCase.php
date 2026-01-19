<?php

namespace App\Application\Roles\UseCases\CRUD;

use App\Domain\Entities\Roles\Role;
use App\Domain\Interfaces\Roles\RoleRepositoryInterface;

class UpdateRoleUseCase
{
    public function __construct(
        private readonly RoleRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, array $data): Role
    {
        $existingRole = $this->repository->findByIdOrFail($id);

        // Create new role instance with updated data
        $updatedRole = Role::fromPrimitives(
            id: $id,
            name: $data['name'] ?? $existingRole->getName(),
            code: $data['code'] ?? $existingRole->getCode(),
            description: $data['description'] ?? $existingRole->getDescription(),
            active: $data['active'] ?? $existingRole->isActive(),
        );

        return $this->repository->update($updatedRole);
    }
}
