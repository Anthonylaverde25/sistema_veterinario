<?php

namespace App\Application\Roles\UseCases\CRUD;
use App\Domain\Entities\Roles\Role;
use App\Domain\Interfaces\Roles\RoleRepositoryInterface;

class ShowRoleUseCase
{
    public function __construct(
        private readonly RoleRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): Role
    {
        return $this->repository->show($id);
    }
}
