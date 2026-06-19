<?php

namespace App\Application\Batch\Services;

use App\Application\Batch\UseCases\IndexBatchesUseCase;
use App\Application\Batch\UseCases\ShowBatchUseCase;
use App\Application\Batch\UseCases\UpdateBatchUseCase;
use App\Domain\Entities\Batch\Batch;
use App\Domain\Entities\Batch\DTOs\UpdateBatchData;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BatchService
{
    public function __construct(
        private IndexBatchesUseCase $indexBatchesUseCase,
        private ShowBatchUseCase $showBatchUseCase,
        private UpdateBatchUseCase $updateBatchUseCase
    ) {}

    public function index(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->indexBatchesUseCase->execute($filters, $perPage);
    }

    public function show(int $id): ?Batch
    {
        return $this->showBatchUseCase->execute($id);
    }

    public function update(int $id, UpdateBatchData $data): ?Batch
    {
        return $this->updateBatchUseCase->execute($id, $data);
    }
}
