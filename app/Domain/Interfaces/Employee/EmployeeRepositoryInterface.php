<?php

namespace App\Domain\Interfaces\Employee;

use App\Domain\Entities\Employee\Employee;
use Illuminate\Support\Collection;

interface EmployeeRepositoryInterface
{
    public function index(?string $search = null): Collection;

    public function show(int $id): ?Employee;

    public function create(Employee $entity): Employee;

    public function update(Employee $entity): Employee;

    public function delete(int $id): bool;
}
