<?php

namespace App\Application\Batch\UseCases;

use App\Domain\Entities\Batch\Batch;
use App\Domain\Entities\Batch\DTOs\UpdateBatchData;
use App\Domain\Interfaces\Batch\BatchRepositoryInterface;
use Illuminate\Validation\ValidationException;

class UpdateBatchUseCase
{
    public function __construct(
        private BatchRepositoryInterface $repository
    ) {}

    public function execute(int $id, UpdateBatchData $data): ?Batch
    {
        $batch = $this->repository->findById($id);
        if (! $batch) {
            throw ValidationException::withMessages([
                'batch' => ['The batch does not exist.'],
            ]);
        }

        return $this->repository->update($id, $data);
    }
}
