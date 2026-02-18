<?php

namespace App\Application\UnitType\Services;

use App\Application\UnitType\UseCases\CreateUnitTypeUseCase;
use App\Application\UnitType\UseCases\DeleteUnitTypeUseCase;
use App\Application\UnitType\UseCases\GetAllUnitTypesUseCase;
use App\Application\UnitType\UseCases\GetUnitTypeByIdUseCase;
use App\Application\UnitType\UseCases\UpdateUnitTypeUseCase;
use App\Domain\Entities\UnitType\DTOs\CreateUnitTypeData;
use App\Domain\Entities\UnitType\DTOs\UpdateUnitTypeData;
use App\Domain\Entities\UnitType\UnitType;

class UnitTypeService
{
    public function __construct(
        private CreateUnitTypeUseCase $createUseCase,
        private UpdateUnitTypeUseCase $updateUseCase,
        private DeleteUnitTypeUseCase $deleteUseCase,
        private GetUnitTypeByIdUseCase $getByIdUseCase,
        private GetAllUnitTypesUseCase $getAllUseCase,
    ) {
    }

    public function create(CreateUnitTypeData $data): UnitType
    {
        return $this->createUseCase->execute($data);
    }

    public function update(int $id, UpdateUnitTypeData $data): UnitType
    {
        return $this->updateUseCase->execute($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->deleteUseCase->execute($id);
    }

    public function show(int $id): ?UnitType
    {
        return $this->getByIdUseCase->execute($id);
    }

    public function index(): array
    {
        return $this->getAllUseCase->execute();
    }
}
