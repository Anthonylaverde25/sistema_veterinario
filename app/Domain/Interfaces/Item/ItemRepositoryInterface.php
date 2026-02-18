<?php
namespace App\Domain\Interfaces\Item;
use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Domain\Entities\Item\Item;
interface ItemRepositoryInterface
{
    public function create(CreateItemData $data): Item;
    public function update(int $id, UpdateItemData $data): Item;
    public function delete(int $id): bool;
    public function show(int $id): ?Item;
    public function index(): array;
}
