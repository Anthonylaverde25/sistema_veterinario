<?php

namespace App\Domain\Interfaces\Unit;

use App\Domain\Entities\Unit\DTOs\CreateUnitData;
use App\Domain\Entities\Unit\DTOs\UpdateUnitData;
use App\Domain\Entities\Unit\Unit;

interface UnitRepositoryInterface
{
    public function create(Unit $entity): Unit;
    public function update(Unit $entity): Unit;
    public function delete(int $id): bool;
    public function show(int $id): ?Unit;
    public function index(): array;
}
