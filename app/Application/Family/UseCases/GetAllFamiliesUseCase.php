<?php

namespace App\Application\Family\UseCases;

use App\Domain\Interfaces\Family\FamilyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GetAllFamiliesUseCase
{
    public function __construct(
        private FamilyRepositoryInterface $repository
    ) {
    }

    public function execute(): array
    {
        return $this->repository->index();
    }
}
