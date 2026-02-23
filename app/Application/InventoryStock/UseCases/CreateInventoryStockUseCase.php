<?php
namespace App\Application\InventoryStock\UseCases;
use App\Domain\Entities\InventoryStock\DTOs\CreateInventoryStockData;
use App\Domain\Entities\InventoryStock\InventoryStock;
use App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface;
class CreateInventoryStockUseCase
{
    public function __construct(private InventoryStockRepositoryInterface $repository)
    {
    }
    public function execute(CreateInventoryStockData $data): InventoryStock
    {
        $entity = InventoryStock::create($data);
        return $this->repository->create($entity);
    }
}
