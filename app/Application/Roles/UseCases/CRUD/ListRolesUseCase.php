<?php

namespace App\Application\Roles\UseCases\CRUD;

use App\Domain\Interfaces\Roles\RoleRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ListRolesUseCase
{
    public function __construct(
        private readonly RoleRepositoryInterface $repository
    ) {
    }

    public function execute(int $perPage = 15): LengthAwarePaginator
    {
        $result = $this->repository->paginate($perPage);

        // Convert Eloquent models to Domain entities
        $roles = collect($result['data'])->map(fn($model) => $this->repository->toEntity($model));

        $currentPage = $result['meta']['current_page'] ?? 1;

        return new LengthAwarePaginator(
            $roles,
            $result['meta']['total'],
            $result['meta']['per_page'],
            $currentPage,
            [
                'path' => request()->url(),
                'pageName' => 'page',
            ]
        );
    }
}
