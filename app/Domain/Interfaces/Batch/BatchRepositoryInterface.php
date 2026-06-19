<?php

namespace App\Domain\Interfaces\Batch;

use App\Domain\Entities\Batch\Batch;
use App\Domain\Entities\Batch\DTOs\UpdateBatchData;

interface BatchRepositoryInterface
{
    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function index(array $filters = [], int $perPage = 15);

    public function findById(int $id): ?Batch;

    public function update(int $id, UpdateBatchData $data): ?Batch;
}
