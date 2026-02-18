<?php
namespace App\Infrastructure\Persistence\Eloquent\Repositories\InventoryStock;
use App\Domain\Entities\InventoryStock\DTOs\CreateInventoryStockData;
use App\Domain\Entities\InventoryStock\DTOs\UpdateInventoryStockData;
use App\Domain\Entities\InventoryStock\InventoryStock;
use App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\InventoryStockMapper;
use App\Models\InventoryStock as EloquentInventoryStock;

class EloquentInventoryStockRepositoryCrud implements InventoryStockRepositoryInterface
{
    private array $relations = ['store', 'item'];

    public function index(): array
    {
        $stocks = EloquentInventoryStock::with($this->relations)
            ->whereHas('store', fn($q) => $q->where('company_id', auth()->user()->active_company_id))
            ->get();
        return $stocks->map(fn(EloquentInventoryStock $m) => InventoryStockMapper::toDomain($m))->toArray();
    }

    public function show(int $id): ?InventoryStock
    {
        $model = EloquentInventoryStock::with($this->relations)->find($id);
        return $model ? InventoryStockMapper::toDomain($model) : null;
    }

    public function create(CreateInventoryStockData $data): InventoryStock
    {
        $entity = InventoryStock::create($data);
        $model = EloquentInventoryStock::create($entity->toPrimitives());
        return InventoryStockMapper::toDomain($model->load($this->relations));
    }

    public function update(int $id, UpdateInventoryStockData $data): InventoryStock
    {
        $model = EloquentInventoryStock::findOrFail($id);
        $entity = InventoryStockMapper::toDomain($model);
        $updated = $entity->updateFrom($data);
        $model->update($updated->toPrimitives());
        return InventoryStockMapper::toDomain($model->fresh()->load($this->relations));
    }

    public function delete(int $id): bool
    {
        return EloquentInventoryStock::findOrFail($id)->delete();
    }
}
