<?php

namespace App\Application\Employee\UseCases;

use App\Domain\Interfaces\Employee\EmployeeRepositoryInterface;
use Illuminate\Support\Collection;

class GetEmployeesUseCase
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository
    ) {}

    public function execute(?string $search = null): Collection
    {
        return $this->repository->index($search);
    }
}
