<?php

namespace App\Application\UnitType\UseCases;

use App\Domain\Entities\UnitType\DTOs\UpdateUnitTypeData;
use App\Domain\Entities\UnitType\UnitType;
use App\Domain\Interfaces\UnitType\UnitTypeRepositoryInterface;

class UpdateUnitTypeUseCase
{
    public function __construct(
        private UnitTypeRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, UpdateUnitTypeData $data): UnitType
    {
        return $this->repository->update($id, $data);
    }
}
