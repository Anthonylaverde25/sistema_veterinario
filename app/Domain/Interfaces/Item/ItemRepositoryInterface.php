<?php

namespace App\Domain\Interfaces\Item;

use App\Domain\Entities\Item\Item;

interface ItemRepositoryInterface
{
    public function create(Item $entity): Item;

    public function update(Item $entity): Item;

    public function delete(int $id): bool;

    public function show(int $id): ?Item;

    public function index(): array;

    /**
     * @param array $ids
     * @return array<Item>
     */
    public function findManyByIds(array $ids): array;

    /**
     * @param int $companyId
     * @return array<Item>
     */
    public function getPosCatalog(int $companyId): array;
}
