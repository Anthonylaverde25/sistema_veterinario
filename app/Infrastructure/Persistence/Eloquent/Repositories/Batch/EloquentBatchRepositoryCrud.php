<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Batch;

use App\Domain\Entities\Batch\Batch as DomainBatch;
use App\Domain\Entities\Batch\DTOs\UpdateBatchData;
use App\Domain\Interfaces\Batch\BatchRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\BatchMapper;
use App\Models\Batch as EloquentBatch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentBatchRepositoryCrud implements BatchRepositoryInterface
{
    public function index(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = EloquentBatch::with(['item.physicalProfile', 'partner']);

        if (! empty($filters['store_id'])) {
            $storeId = $filters['store_id'];
            $query->whereHas('stockBatches', function ($q) use ($storeId) {
                $q->where('store_id', $storeId);
            });
            // Sum stock only for this store
            $query->withSum(['stockBatches as current_stock' => function ($q) use ($storeId) {
                $q->where('store_id', $storeId);
            }], 'quantity_on_hand');
        } else {
            // Sum stock across all stores
            $query->withSum('stockBatches as current_stock', 'quantity_on_hand');
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('internal_batch_number', 'like', "%{$search}%")
                    ->orWhere('supplier_batch_number', 'like', "%{$search}%")
                    ->orWhereHas('item', function ($qi) use ($search) {
                        $qi->where('sku', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $paginator = $query->orderBy('created_at', 'desc')->paginate($perPage);

        $paginator->through(fn ($item) => BatchMapper::toDomain($item));

        return $paginator;
    }

    public function findById(int $id): ?DomainBatch
    {
        $eloquent = EloquentBatch::with(['item.physicalProfile', 'partner'])
            ->withSum('stockBatches as current_stock', 'quantity_on_hand')
            ->find($id);

        if (! $eloquent) {
            return null;
        }

        return BatchMapper::toDomain($eloquent);
    }

    public function update(int $id, UpdateBatchData $data): ?DomainBatch
    {
        $eloquent = EloquentBatch::find($id);

        if (! $eloquent) {
            return null;
        }

        $eloquent->update([
            'supplier_batch_number' => $data->supplier_batch_number,
            'manufactured_date' => $data->manufactured_date,
            'expiry_date' => $data->expiry_date,
            'status' => $data->status,
        ]);

        return $this->findById($id);
    }
}
