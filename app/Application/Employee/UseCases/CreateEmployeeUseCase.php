<?php

namespace App\Application\Employee\UseCases;

use App\Domain\Entities\Employee\DTOs\CreateEmployeeData;
use App\Domain\Entities\Employee\Employee;
use App\Domain\Interfaces\Employee\EmployeeRepositoryInterface;

class CreateEmployeeUseCase
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository
    ) {}

    public function execute(CreateEmployeeData $data): Employee
    {
        $entity = Employee::create($data);

        return $this->repository->create($entity);
    }
}
