<?php

namespace App\Domain\Interfaces\Users;

use App\Domain\Entities\Users\User;

interface UserRepositoryInterface
{
    public function show(int $id): User;

    public function index(): array;

    public function paginate(int $perPage = 15): array;

    public function store(User $user): User;

    public function update(User $user): User;

    public function destroy(int $id): bool;

    public function findByEmail(string $email): ?User;

    public function associateEmployees(int $userId, array $employeeIds): User;
}

