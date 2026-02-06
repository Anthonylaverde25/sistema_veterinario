<?php

namespace App\Domain\Interfaces\Family;

use App\Domain\Entities\Family\DTOs\CreateFamilyData;
use App\Domain\Entities\Family\DTOs\UpdateFamilyData;
use App\Domain\Entities\Family\Family;

interface FamilyRepositoryInterface
{
    public function create(CreateFamilyData $data): Family;
    public function update(int $id, UpdateFamilyData $data): Family;
    public function delete(int $id): bool;
    public function show(int $id): ?Family;
    public function index(): array;
}
