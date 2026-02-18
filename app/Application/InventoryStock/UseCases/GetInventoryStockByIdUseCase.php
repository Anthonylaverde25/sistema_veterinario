<?php
namespace App\Application\InventoryStock\UseCases;
use App\Domain\Entities\InventoryStock\InventoryStock;
use App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface;
class GetInventoryStockByIdUseCase
{
    public function __construct(private InventoryStockRepositoryInterface $repository)
    {
    }
    public function execute(int $id): ?InventoryStock
    {
        return $this->repository->show($id);
    }
}
