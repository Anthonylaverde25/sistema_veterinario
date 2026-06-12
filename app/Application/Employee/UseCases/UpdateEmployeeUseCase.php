<?php

namespace App\Application\Employee\UseCases;

use App\Domain\Entities\Employee\DTOs\UpdateEmployeeData;
use App\Domain\Entities\Employee\Employee;
use App\Domain\Interfaces\Employee\EmployeeRepositoryInterface;

class UpdateEmployeeUseCase
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository
    ) {}

    public function execute(int $id, UpdateEmployeeData $data): Employee
    {
        $existing = $this->repository->show($id);

        if (! $existing) {
            throw new \InvalidArgumentException("Employee with ID {$id} not found");
        }

        $entity = $existing->updateFrom($data);

        return $this->repository->update($entity);
    }
}
