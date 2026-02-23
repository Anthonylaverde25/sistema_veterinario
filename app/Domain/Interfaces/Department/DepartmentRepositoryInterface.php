<?php

namespace App\Domain\Interfaces\Department;

use App\Domain\Entities\Department\Department;

interface DepartmentRepositoryInterface
{
    /**
     * @return Department[]
     */
    public function all(): array;

    /**
     * @return Department[]
     */
    public function allWithChildren(): array;

    public function find(int $id): ?Department;

    public function create(Department $entity): Department;

    public function update(Department $entity): Department;

    public function delete(int $id): bool;
}
