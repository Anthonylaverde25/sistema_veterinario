<?php

namespace App\Application\Companies\UseCases\CRUD;

use App\Domain\Interfaces\Companies\CompanyRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ListCompaniesUseCase
{
    public function __construct(
        private readonly CompanyRepositoryInterface $repository
    ) {
    }

    public function execute(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->index($perPage);
    }
}
