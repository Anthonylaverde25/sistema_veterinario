<?php
namespace App\Domain\Interfaces\InventoryStock;
use App\Domain\Entities\InventoryStock\DTOs\CreateInventoryStockData;
use App\Domain\Entities\InventoryStock\DTOs\UpdateInventoryStockData;
use App\Domain\Entities\InventoryStock\InventoryStock;
interface InventoryStockRepositoryInterface
{
    public function create(CreateInventoryStockData $data): InventoryStock;
    public function update(int $id, UpdateInventoryStockData $data): InventoryStock;
    public function delete(int $id): bool;
    public function show(int $id): ?InventoryStock;
    public function index(): array;
}
