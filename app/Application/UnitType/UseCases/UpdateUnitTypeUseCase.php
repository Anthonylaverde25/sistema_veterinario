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
        $entity = $this->repository->show($id);

        if (!$entity) {
            throw new \Exception("UnitType not found");
        }

        $updatedEntity = $entity->updateFrom($data);
        return $this->repository->update($updatedEntity);
    }
}
