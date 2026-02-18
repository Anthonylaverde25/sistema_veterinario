<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Item;

use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Domain\Entities\Item\Item;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\ItemMapper;
use App\Models\Item as EloquentItem;
use App\Models\ItemPhysicalProfile;
use App\Models\ItemServiceProfile;

class EloquentItemRepositoryCrud implements ItemRepositoryInterface
{
    private array $relations = ['unit', 'category', 'family', 'taxes', 'physicalProfile', 'serviceProfile', 'inventory', 'inventory.store'];

    public function index(): array
    {
        $items = EloquentItem::forActiveCompany()->with($this->relations)->get();
        return $items->map(fn(EloquentItem $m) => ItemMapper::toDomain($m))->toArray();
    }

    public function show(int $id): ?Item
    {
        $model = EloquentItem::with($this->relations)->find($id);
        return $model ? ItemMapper::toDomain($model) : null;
    }

    public function create(CreateItemData $data): Item
    {
        $entity = Item::create($data);
        $model = EloquentItem::create($entity->toPrimitives());

        // Sync Tax Rates (Many-to-Many)
        if (!empty($data->taxRateIds)) {
            $model->taxes()->sync($data->taxRateIds);
        }

        // Create Profile based on type
        if ($data->type === 'physical' && $data->physicalProfile) {
            ItemPhysicalProfile::create([
                'item_id' => $model->id,
                'barcode' => $data->physicalProfile['barcode'] ?? null,
                'weight' => $data->physicalProfile['weight'] ?? null,
                'dimensions' => $data->physicalProfile['dimensions'] ?? null,
                'is_inventoriable' => $data->physicalProfile['is_inventoriable'] ?? true,
            ]);
        }

        if ($data->type === 'service' && $data->serviceProfile) {
            ItemServiceProfile::create([
                'item_id' => $model->id,
                'estimated_time' => $data->serviceProfile['estimated_time'] ?? null,
                'req_scheduling' => $data->serviceProfile['req_scheduling'] ?? false,
            ]);
        }

        return ItemMapper::toDomain($model->load($this->relations));
    }

    public function update(int $id, UpdateItemData $data): Item
    {
        $model = EloquentItem::findOrFail($id);
        $entity = ItemMapper::toDomain($model);
        $updated = $entity->updateFrom($data);

        $model->update($updated->toPrimitives());

        // Sync Tax Rates
        if ($data->taxRateIds !== null) {
            $model->taxes()->sync($data->taxRateIds);
        }

        // Update Profile
        if ($model->type === 'physical' && $data->physicalProfile) {
            ItemPhysicalProfile::updateOrCreate(
                ['item_id' => $model->id],
                $data->physicalProfile
            );
        }

        if ($model->type === 'service' && $data->serviceProfile) {
            ItemServiceProfile::updateOrCreate(
                ['item_id' => $model->id],
                $data->serviceProfile
            );
        }

        return ItemMapper::toDomain($model->fresh()->load($this->relations));
    }

    public function delete(int $id): bool
    {
        return EloquentItem::findOrFail($id)->delete();
    }
}
