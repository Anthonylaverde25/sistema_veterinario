<?php
namespace App\Application\Item\UseCases;
use App\Domain\Entities\Item\Item;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
class GetItemByIdUseCase
{
    public function __construct(private ItemRepositoryInterface $repository)
    {
    }
    public function execute(int $id): ?Item
    {
        return $this->repository->show($id);
    }
}
