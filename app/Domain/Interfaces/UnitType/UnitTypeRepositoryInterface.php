<?php

namespace App\Domain\Interfaces\UnitType;

use App\Domain\Entities\UnitType\UnitType;

interface UnitTypeRepositoryInterface
{
    public function create(UnitType $entity): UnitType;

    public function update(UnitType $entity): UnitType;

    public function delete(int $id): bool;

    public function show(int $id): ?UnitType;

    public function index(): array;
}
