<?php
namespace App\Domain\Interfaces\Item;
use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Domain\Entities\Item\Item;
interface ItemRepositoryInterface
{
    public function create(Item $entity): Item;
    public function update(Item $entity): Item;
    public function delete(int $id): bool;
    public function show(int $id): ?Item;
    public function index(): array;
}
