<?php

namespace App\Application\BankAccounts\UseCases\CRUD;

use App\Domain\Interfaces\BankAccounts\BankAccountRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ListBankAccountsUseCase
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository
    ) {
    }

    public function execute(int $perPage = 15): LengthAwarePaginator
    {
        $result = $this->repository->paginate($perPage);

        // Convert Eloquent models to Domain entities
        $bankAccounts = collect($result['data'])->map(fn($model) => $this->repository->toEntity($model));

        $currentPage = $result['meta']['current_page'] ?? 1;

        return new LengthAwarePaginator(
            $bankAccounts,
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
