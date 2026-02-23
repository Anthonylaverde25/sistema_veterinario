<?php
namespace App\Application\Item\UseCases;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Domain\Entities\Item\Item;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
class UpdateItemUseCase
{
    public function __construct(private ItemRepositoryInterface $repository)
    {
    }
    public function execute(int $id, UpdateItemData $data): Item
    {
        $entity = $this->repository->show($id);

        if (!$entity) {
            throw new \Exception("Item not found");
        }

        $updatedEntity = $entity->updateFrom($data);
        return $this->repository->update($updatedEntity);
    }
}
