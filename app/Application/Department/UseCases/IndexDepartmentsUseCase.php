<?php

namespace App\Application\Department\UseCases;

use App\Domain\Entities\Department\Department;
use App\Domain\Interfaces\Department\DepartmentRepositoryInterface;

class IndexDepartmentsUseCase
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $departmentRepository
    ) {}

    /**
     * @return Department[]
     */
    public function execute(): array
    {
        return $this->departmentRepository->allWithChildren();
    }
}
