<?php
namespace App\Application\InventoryStock\UseCases;
use App\Domain\Entities\InventoryStock\DTOs\UpdateInventoryStockData;
use App\Domain\Entities\InventoryStock\InventoryStock;
use App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface;
class UpdateInventoryStockUseCase
{
    public function __construct(private InventoryStockRepositoryInterface $repository)
    {
    }
    public function execute(int $id, UpdateInventoryStockData $data): InventoryStock
    {
        return $this->repository->update($id, $data);
    }
}
