<?php
namespace App\Application\InventoryStock\UseCases;
use App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface;
class GetAllInventoryStockUseCase
{
    public function __construct(private InventoryStockRepositoryInterface $repository)
    {
    }
    public function execute(): array
    {
        return $this->repository->index();
    }
}
