<?php

namespace App\Application\UnitType\UseCases;

use App\Domain\Entities\UnitType\UnitType;
use App\Domain\Interfaces\UnitType\UnitTypeRepositoryInterface;

class GetUnitTypeByIdUseCase
{
    public function __construct(
        private UnitTypeRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): ?UnitType
    {
        return $this->repository->show($id);
    }
}
