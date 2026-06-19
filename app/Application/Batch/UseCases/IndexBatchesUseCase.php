<?php

namespace App\Application\Batch\UseCases;

use App\Domain\Interfaces\Batch\BatchRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IndexBatchesUseCase
{
    public function __construct(
        private BatchRepositoryInterface $repository
    ) {}

    public function execute(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->index($filters, $perPage);
    }
}
