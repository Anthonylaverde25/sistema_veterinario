<?php

namespace App\Application\UnitType\UseCases;

use App\Domain\Entities\UnitType\DTOs\CreateUnitTypeData;
use App\Domain\Entities\UnitType\UnitType;
use App\Domain\Interfaces\UnitType\UnitTypeRepositoryInterface;

class CreateUnitTypeUseCase
{
    public function __construct(
        private UnitTypeRepositoryInterface $repository
    ) {
    }

    public function execute(CreateUnitTypeData $data): UnitType
    {
        $entity = UnitType::create($data);
        return $this->repository->create($entity);
    }
}
