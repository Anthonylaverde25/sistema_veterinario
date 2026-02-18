<?php

namespace App\Application\Item\Services;

use App\Application\Item\UseCases\CreateItemUseCase;
use App\Application\Item\UseCases\DeleteItemUseCase;
use App\Application\Item\UseCases\GetAllItemsUseCase;
use App\Application\Item\UseCases\GetItemByIdUseCase;
use App\Application\Item\UseCases\UpdateItemUseCase;
use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Domain\Entities\Item\Item;

class ItemService
{
    public function __construct(
        private CreateItemUseCase $createUseCase,
        private UpdateItemUseCase $updateUseCase,
        private DeleteItemUseCase $deleteUseCase,
        private GetItemByIdUseCase $getByIdUseCase,
        private GetAllItemsUseCase $getAllUseCase,
    ) {
    }

    public function create(CreateItemData $data): Item
    {
        return $this->createUseCase->execute($data);
    }
    public function update(int $id, UpdateItemData $data): Item
    {
        return $this->updateUseCase->execute($id, $data);
    }
    public function delete(int $id): bool
    {
        return $this->deleteUseCase->execute($id);
    }
    public function show(int $id): ?Item
    {
        return $this->getByIdUseCase->execute($id);
    }
    public function index(): array
    {
        return $this->getAllUseCase->execute();
    }
}
