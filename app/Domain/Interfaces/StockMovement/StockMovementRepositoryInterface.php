<?php

namespace App\Domain\Interfaces\StockMovement;

use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Entities\StockMovement\StockMovement;

interface StockMovementRepositoryInterface
{
    public function create(RegisterStockMovementData $data): StockMovement;

    public function getByItemId(int $itemId, int $perPage = 15);
}
