<?php

namespace App\Application\StockMovement\UseCases;

use App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IndexAllStockMovementsUseCase
{
    public function __construct(
        private StockMovementRepositoryInterface $repository
    ) {}

    /**
     * Devuelve todos los movimientos físicos filtrados y paginados.
     */
    public function execute(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getAllPaginated($filters, $perPage);
    }
}
