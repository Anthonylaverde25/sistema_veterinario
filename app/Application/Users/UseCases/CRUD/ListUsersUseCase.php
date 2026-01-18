<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Interfaces\Users\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ListUsersUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $perPage = 15): LengthAwarePaginator
    {
        $result = $this->repository->paginate($perPage);
        
        // Convert Eloquent models to Domain entities
        $users = collect($result['data'])->map(fn($model) => $this->repository->toEntity($model));

        $currentPage = $result['meta']['current_page'] ?? 1;

        return new LengthAwarePaginator(
            $users,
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
