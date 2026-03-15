<?php

namespace App\Domain\Interfaces\InventoryStock;

use App\Domain\Entities\InventoryStock\InventoryStock;

interface InventoryStockRepositoryInterface
{
    public function create(InventoryStock $entity): InventoryStock;

    public function update(InventoryStock $entity): InventoryStock;

    public function delete(int $id): bool;

    public function show(int $id): ?InventoryStock;

    public function index(): array;
}
