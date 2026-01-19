<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Domain\Entities\Users\User;
use App\Models\User as UserModel;
use App\Domain\Enums\UserStatus;

class UserRepository implements UserRepositoryInterface
{
    public function findById(int $id): ?User
    {
        $model = UserModel::with('role')->find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function findByIdOrFail(int $id): User
    {
        $model = UserModel::with('role')->findOrFail($id);
        return $this->toEntity($model);
    }

    public function findByEmailOrFail(string $email): User
    {
        $model = UserModel::with('role')->where('email', $email)->firstOrFail();
        return $this->toEntity($model);
    }

    public function findAll(): array
    {
        return UserModel::with('role')
            ->get()
            ->map(fn($model) => $this->toEntity($model))
            ->toArray();
    }

    public function paginate(int $perPage = 15): array
    {
        $paginator = UserModel::with('role')->paginate($perPage);

        return [
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    public function save(User $user): User
    {
        $model = $this->toModel($user);
        $model->save();

        return $this->toEntity($model);
    }

    public function update(User $user): User
    {
        if ($user->getId() === null) {
            throw new \InvalidArgumentException("User ID is required for update");
        }

        $model = UserModel::findOrFail($user->getId());
        $model->fill($this->userToArray($user));
        $model->save();

        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return UserModel::destroy($id) > 0;
    }

    public function toModel(User $user): UserModel
    {
        $attributes = $this->userToArray($user);

        if ($user->getId()) {
            $model = UserModel::find($user->getId());
            $model?->fill($attributes);
            return $model ?? new UserModel($attributes);
        }

        return new UserModel($attributes);
    }

    public function toEntity(UserModel $model): User
    {
        // Convert Role model to Role entity if exists
        $roleEntity = null;
        if ($model->role) {
            $roleEntity = \App\Domain\Entities\Roles\Role::fromPrimitives(
                id: $model->role->id,
                name: $model->role->name,
                code: $model->role->code,
                description: $model->role->description,
                active: (bool) $model->role->active,
            );
        }

        return new User(
            id: $model->id,
            name: $model->name,
            lastName: $model->last_name,
            email: $model->email,
            phone: $model->phone,
            address: $model->address,
            siglas: $model->siglas,
            color: $model->color,
            status: UserStatus::from($model->status),
            password: $model->password,
            observations: $model->observations,
            emailVerifiedAt: $model->email_verified_at?->toDateTimeString(),
            role: $roleEntity
        );
    }

    private function userToArray(User $user): array
    {
        return [
            'name' => $user->getName(),
            'last_name' => $user->getLastName(),
            'email' => $user->getEmail(),
            'phone' => $user->getPhone(),
            'address' => $user->getAddress(),
            'siglas' => $user->getSiglas(),
            'color' => $user->getColor(),
            'status' => $user->getStatus()->value,
            'password' => $user->getPassword(),
            'observations' => $user->getObservations(),
            'email_verified_at' => $user->getEmailVerifiedAt(),
        ];
    }
}
