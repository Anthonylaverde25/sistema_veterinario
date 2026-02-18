<?php

namespace App\Application\Unit\Services;

use App\Application\Unit\UseCases\CreateUnitUseCase;
use App\Application\Unit\UseCases\DeleteUnitUseCase;
use App\Application\Unit\UseCases\GetAllUnitsUseCase;
use App\Application\Unit\UseCases\GetUnitByIdUseCase;
use App\Application\Unit\UseCases\UpdateUnitUseCase;
use App\Domain\Entities\Unit\DTOs\CreateUnitData;
use App\Domain\Entities\Unit\DTOs\UpdateUnitData;
use App\Domain\Entities\Unit\Unit;

class UnitService
{
    public function __construct(
        private CreateUnitUseCase $createUseCase,
        private UpdateUnitUseCase $updateUseCase,
        private DeleteUnitUseCase $deleteUseCase,
        private GetUnitByIdUseCase $getByIdUseCase,
        private GetAllUnitsUseCase $getAllUseCase,
    ) {
    }

    public function create(CreateUnitData $data): Unit
    {
        return $this->createUseCase->execute($data);
    }
    public function update(int $id, UpdateUnitData $data): Unit
    {
        return $this->updateUseCase->execute($id, $data);
    }
    public function delete(int $id): bool
    {
        return $this->deleteUseCase->execute($id);
    }
    public function show(int $id): ?Unit
    {
        return $this->getByIdUseCase->execute($id);
    }
    public function index(): array
    {
        return $this->getAllUseCase->execute();
    }
}
