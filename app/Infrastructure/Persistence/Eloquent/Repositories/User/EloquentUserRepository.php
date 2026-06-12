<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\User;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Models\User as UserModel;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function show(int $id): User
    {
        $model = UserModel::with(['role', 'activeCompany.addresses', 'activeCompany.contacts', 'authorizedEmployees'])->findOrFail($id);

        return $model->toEntity();
    }

    public function index(): array
    {
        return UserModel::with(['role', 'activeCompany.addresses', 'activeCompany.contacts', 'authorizedEmployees'])
            ->ForActiveCompany()
            ->get()
            ->map(fn ($model) => $model->toEntity())
            ->toArray();
    }

    public function paginate(int $perPage = 15): array
    {
        $paginator = UserModel::with(['role', 'activeCompany.addresses', 'activeCompany.contacts', 'authorizedEmployees'])->ForActiveCompany()->paginate($perPage);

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

    public function store(User $user): User
    {
        $model = $user->toModel();
        $model->save();

        return $model->toEntity();
    }

    public function update(User $user): User
    {
        $model = UserModel::findOrFail($user->getId());
        $model->fill($user->toArray());
        $model->save();

        return $model->toEntity();
    }

    public function destroy(int $id): bool
    {
        return UserModel::destroy($id) > 0;
    }

    public function findByEmail(string $email): ?User
    {
        $model = UserModel::with(['role', 'activeCompany.addresses', 'activeCompany.contacts', 'companies'])->where('email', $email)->first();

        return $model?->toEntity();
    }

    public function associateEmployees(int $userId, array $employeeIds): User
    {
        $model = UserModel::findOrFail($userId);
        $model->authorizedEmployees()->sync($employeeIds);
        $model->load(['role', 'activeCompany.addresses', 'activeCompany.contacts', 'authorizedEmployees']);

        return $model->toEntity();
    }
}
