<?php

namespace App\Application\InventoryStock\Services;

use App\Application\InventoryStock\UseCases\CreateInventoryStockUseCase;
use App\Application\InventoryStock\UseCases\DeleteInventoryStockUseCase;
use App\Application\InventoryStock\UseCases\GetAllInventoryStockUseCase;
use App\Application\InventoryStock\UseCases\GetInventoryStockByIdUseCase;
use App\Application\InventoryStock\UseCases\UpdateInventoryStockUseCase;
use App\Domain\Entities\InventoryStock\DTOs\CreateInventoryStockData;
use App\Domain\Entities\InventoryStock\DTOs\UpdateInventoryStockData;
use App\Domain\Entities\InventoryStock\InventoryStock;

class InventoryStockService
{
    public function __construct(
        private CreateInventoryStockUseCase $createUseCase,
        private UpdateInventoryStockUseCase $updateUseCase,
        private DeleteInventoryStockUseCase $deleteUseCase,
        private GetInventoryStockByIdUseCase $getByIdUseCase,
        private GetAllInventoryStockUseCase $getAllUseCase,
    ) {}

    public function create(CreateInventoryStockData $data): InventoryStock
    {
        return $this->createUseCase->execute($data);
    }

    public function update(int $id, UpdateInventoryStockData $data): InventoryStock
    {
        return $this->updateUseCase->execute($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->deleteUseCase->execute($id);
    }

    public function show(int $id): ?InventoryStock
    {
        return $this->getByIdUseCase->execute($id);
    }

    public function index(): array
    {
        return $this->getAllUseCase->execute();
    }
}
