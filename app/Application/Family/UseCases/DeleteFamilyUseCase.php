<?php

namespace App\Application\Family\UseCases;

use App\Domain\Interfaces\Family\FamilyRepositoryInterface;

class DeleteFamilyUseCase
{
    public function __construct(
        private FamilyRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
