<?php
namespace App\Application\Item\UseCases;
use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\Item;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
class CreateItemUseCase
{
    public function __construct(private ItemRepositoryInterface $repository)
    {
    }
    public function execute(CreateItemData $data): Item
    {
        return $this->repository->create($data);
    }
}
