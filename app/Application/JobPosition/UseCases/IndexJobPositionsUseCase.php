<?php

namespace App\Application\JobPosition\UseCases;

use App\Domain\Interfaces\JobPosition\JobPositionRepositoryInterface;
use Illuminate\Support\Collection;

class IndexJobPositionsUseCase
{
    public function __construct(
        private readonly JobPositionRepositoryInterface $repository
    ) {}

    public function execute(?int $departmentId = null): Collection
    {
        return $this->repository->index($departmentId);
    }
}
