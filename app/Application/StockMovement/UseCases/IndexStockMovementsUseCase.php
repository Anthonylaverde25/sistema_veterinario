<?php

namespace App\Application\StockMovement\UseCases;

use App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IndexStockMovementsUseCase
{
    public function __construct(
        private StockMovementRepositoryInterface $repository
    ) {
    }

    /**
     * Devuelve el historial de movimientos físicos (con paginación).
     */
    public function execute(int $itemId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getByItemId($itemId, $perPage);
    }
}
