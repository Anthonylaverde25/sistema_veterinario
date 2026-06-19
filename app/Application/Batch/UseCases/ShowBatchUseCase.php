<?php

namespace App\Application\Batch\UseCases;

use App\Domain\Entities\Batch\Batch;
use App\Domain\Interfaces\Batch\BatchRepositoryInterface;

class ShowBatchUseCase
{
    public function __construct(
        private BatchRepositoryInterface $repository
    ) {}

    public function execute(int $id): ?Batch
    {
        return $this->repository->findById($id);
    }
}
