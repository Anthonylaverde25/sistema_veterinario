<?php

namespace App\Domain\Interfaces\StockMovement;

use App\Domain\Entities\StockMovement\StockMovement;

interface StockMovementRepositoryInterface
{
    public function create(StockMovement $entity): StockMovement;

    public function getByItemId(int $itemId, int $perPage = 15);

    public function getAllPaginated(array $filters, int $perPage = 15);
}
