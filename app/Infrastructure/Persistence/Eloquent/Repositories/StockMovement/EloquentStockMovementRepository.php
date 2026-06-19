<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\StockMovement;

use App\Domain\Entities\StockMovement\StockMovement as DomainStockMovement;
use App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\StockMovementMapper;
use App\Models\StockMovement as EloquentStockMovement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentStockMovementRepository implements StockMovementRepositoryInterface
{
    public function create(DomainStockMovement $entity): DomainStockMovement
    {
        $eloquent = EloquentStockMovement::create($entity->toPrimitives());

        return StockMovementMapper::toDomain($eloquent);
    }

    public function getByItemId(int $itemId, int $perPage = 15): LengthAwarePaginator
    {
        // Eloquent returns a length-aware paginator. We could map this to a Domain specific paginator
        // if needed, but for typical API endpoints, returning Eloquent's paginator directly
        // (after optionally transforming items via a Resource or Mapper) is common.
        // For now, we will return the Eloquent paginator, but the items within it could be
        // transformed if the controller requires domain entities. Usually APIs use Eloquent models + Resources.
        return EloquentStockMovement::with([
            'sourceStore:id,name',
            'destinationStore:id,name',
            'user:id,name,email',
        ])
            ->where('item_id', $itemId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getAllPaginated(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = EloquentStockMovement::with([
            'item:id,name,sku',
            'batch:id,internal_batch_number,supplier_batch_number,partner_id',
            'batch.partner:id,name',
            'sourceStore:id,name',
            'destinationStore:id,name',
            'user:id,name,email',
        ]);

        if (! empty($filters['item_id'])) {
            $query->where('item_id', $filters['item_id']);
        }

        if (! empty($filters['partner_id'])) {
            $partnerId = $filters['partner_id'];
            $query->where(function ($q) use ($partnerId) {
                $q->whereHas('batch', function ($qb) use ($partnerId) {
                    $qb->where('partner_id', $partnerId);
                })
                    ->orWhereHas('item.partners', function ($qp) use ($partnerId) {
                        $qp->where('partners.id', $partnerId);
                    });
            });
        }

        if (! empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }
}
