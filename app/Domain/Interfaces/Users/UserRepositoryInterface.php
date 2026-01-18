<?php

namespace App\Domain\Interfaces\Users;

use App\Domain\Entities\Users\User;
use App\Models\User as UserModel;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;
    public function findByIdOrFail(int $id): User;
    public function findByEmailOrFail(string $email): User;
    public function findAll(): array;
    public function paginate(int $perPage = 15): array;
    public function save(User $user): User;
    public function update(User $user): User;
    public function delete(int $id): bool;
    public function toModel(User $user): UserModel;
    public function toEntity(UserModel $model): User;
}
