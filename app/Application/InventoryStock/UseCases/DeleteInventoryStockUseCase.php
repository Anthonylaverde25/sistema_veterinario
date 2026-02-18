<?php
namespace App\Application\InventoryStock\UseCases;
use App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface;
class DeleteInventoryStockUseCase
{
    public function __construct(private InventoryStockRepositoryInterface $repository)
    {
    }
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
