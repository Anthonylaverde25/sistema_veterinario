<?php

namespace App\Domain\Interfaces\UnitType;

use App\Domain\Entities\UnitType\DTOs\CreateUnitTypeData;
use App\Domain\Entities\UnitType\DTOs\UpdateUnitTypeData;
use App\Domain\Entities\UnitType\UnitType;

interface UnitTypeRepositoryInterface
{
    public function create(CreateUnitTypeData $data): UnitType;
    public function update(int $id, UpdateUnitTypeData $data): UnitType;
    public function delete(int $id): bool;
    public function show(int $id): ?UnitType;
    public function index(): array;
}
