<?php

namespace App\Application\UnitType\UseCases;

use App\Domain\Interfaces\UnitType\UnitTypeRepositoryInterface;

class DeleteUnitTypeUseCase
{
    public function __construct(
        private UnitTypeRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
