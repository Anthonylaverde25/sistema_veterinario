<?php

namespace App\Application\UnitType\UseCases;

use App\Domain\Interfaces\UnitType\UnitTypeRepositoryInterface;

class GetAllUnitTypesUseCase
{
    public function __construct(
        private UnitTypeRepositoryInterface $repository
    ) {
    }

    public function execute(): array
    {
        return $this->repository->index();
    }
}
