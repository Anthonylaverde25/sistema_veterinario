<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Item;

use App\Application\Item\Validation\UniqueTaxTypePerItemValidator;
use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Domain\Entities\Item\Item;
use App\Domain\Entities\InventoryStock\DTOs\CreateInventoryStockData;
use App\Domain\Entities\InventoryStock\DTOs\UpdateInventoryStockData;
use App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\ItemMapper;
use App\Models\Item as EloquentItem;
use App\Models\ItemPhysicalProfile;
use App\Models\ItemServiceProfile;
use Illuminate\Support\Facades\Auth;

class EloquentItemRepositoryCrud implements ItemRepositoryInterface
{
    private array $relations = ['unit', 'category', 'category.parent', 'family', 'partners', 'taxes', 'physicalProfile', 'serviceProfile', 'inventory', 'inventory.store'];

    public function __construct(
        private readonly InventoryStockRepositoryInterface $inventoryStockRepository,
        private readonly UniqueTaxTypePerItemValidator $uniqueTaxTypePerItemValidator,
    ) {
    }

    public function index(): array
    {
        $items = EloquentItem::forActiveCompany()
            ->with($this->relations)
            ->withSum('inventory as total_stock', 'quantity_on_hand')
            ->get();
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
            $this->uniqueTaxTypePerItemValidator->assert($data->taxRateIds);
            $model->taxes()->sync($data->taxRateIds);
        }

        // Sync Partners (Many-to-Many)
        if (!empty($data->partnerIds)) {
            $syncData = [];
            foreach ($data->partnerIds as $i => $pid) {
                $syncData[$pid] = ['is_default' => $i === 0];
            }
            $model->partners()->sync($syncData);
        }

        // Create Profile based on type
        if ($data->type === 'physical' && $data->physicalProfile) {
            ItemPhysicalProfile::create([
                'item_id' => $model->id,
                ...$data->physicalProfile->toCreatePrimitives(),
            ]);
        }

        if ($data->type === 'service' && $data->serviceProfile) {
            ItemServiceProfile::create([
                'item_id' => $model->id,
                ...$data->serviceProfile->toCreatePrimitives(),
            ]);
        }

        // Create Initial Stock if provided (Only for physical items)
        if ($data->type === 'physical' && $data->quantity !== null) {
            $storeId = $data->storeId;

            // If no store provided, try to get default from company settings
            if (!$storeId) {
                $storeId = Auth::user()->activeCompany->settings->default_store_id ?? null;
            }

            // Only create stock if we have a valid store ID
            if ($storeId) {
                $this->inventoryStockRepository->create(
                    CreateInventoryStockData::fromInitialItemStock(
                        storeId: (int) $storeId,
                        itemId: $model->id,
                        quantityOnHand: (float) $data->quantity,
                        lastCountAt: now()->toISOString(),
                    )
                );
            }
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
            $this->uniqueTaxTypePerItemValidator->assert($data->taxRateIds);
            $model->taxes()->sync($data->taxRateIds);
        }

        // Sync Partners
        if ($data->partnerIds !== null) {
            $syncData = [];
            foreach ($data->partnerIds as $i => $pid) {
                $syncData[$pid] = ['is_default' => $i === 0];
            }
            $model->partners()->sync($syncData);
        }

        // Update Profile
        if ($model->type === 'physical' && $data->physicalProfile) {
            ItemPhysicalProfile::updateOrCreate(
                ['item_id' => $model->id],
                $data->physicalProfile->toUpdatePrimitives()
            );
        }

        if ($model->type === 'service' && $data->serviceProfile) {
            ItemServiceProfile::updateOrCreate(
                ['item_id' => $model->id],
                $data->serviceProfile->toUpdatePrimitives()
            );
        }

        // Update stock if provided (Only for physical items)
        if ($model->type === 'physical' && $data->quantity !== null) {
            $storeId = $data->storeId;

            if (!$storeId) {
                $storeId = Auth::user()->activeCompany->settings->default_store_id ?? null;
            }

            if ($storeId) {
                $existingStock = $model->inventory()->where('store_id', $storeId)->first();

                if ($existingStock) {
                    $this->inventoryStockRepository->update(
                        $existingStock->id,
                        UpdateInventoryStockData::fromArray([
                            'quantity_on_hand' => (float) $data->quantity,
                            'last_count_at' => now()->toISOString(),
                        ])
                    );
                } else {
                    $this->inventoryStockRepository->create(
                        CreateInventoryStockData::fromInitialItemStock(
                            storeId: (int) $storeId,
                            itemId: $model->id,
                            quantityOnHand: (float) $data->quantity,
                            lastCountAt: now()->toISOString(),
                        )
                    );
                }
            }
        }

        return ItemMapper::toDomain($model->fresh()->load($this->relations));
    }

    public function delete(int $id): bool
    {
        return EloquentItem::findOrFail($id)->delete();
    }
}
