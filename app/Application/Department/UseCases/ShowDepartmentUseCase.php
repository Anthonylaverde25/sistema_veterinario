<?php

namespace App\Application\Department\UseCases;

use App\Domain\Entities\Department\Department;
use App\Domain\Interfaces\Department\DepartmentRepositoryInterface;
use Illuminate\Validation\ValidationException;

class ShowDepartmentUseCase
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $departmentRepository
    ) {
    }

    public function execute(int $id): Department
    {
        $department = $this->departmentRepository->find($id);

        if (!$department) {
            throw ValidationException::withMessages([
                'department_id' => ['Department not found.'],
            ]);
        }

        return $department;
    }
}
