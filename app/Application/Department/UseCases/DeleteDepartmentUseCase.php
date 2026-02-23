<?php

namespace App\Application\Department\UseCases;

use App\Domain\Interfaces\Department\DepartmentRepositoryInterface;

class DeleteDepartmentUseCase
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $departmentRepository
    ) {
    }

    public function execute(int $id): bool
    {
        return $this->departmentRepository->delete($id);
    }
}
