<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Item;

use App\Application\Item\Validation\UniqueTaxTypePerItemValidator;
use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Domain\Entities\Item\Item;
use App\Domain\Entities\InventoryStock\DTOs\CreateInventoryStockData;
use App\Domain\Entities\InventoryStock\DTOs\UpdateInventoryStockData;
use App\Domain\Entities\Item\ValueObjects\PhysicalProfile;
use App\Domain\Entities\Item\ValueObjects\ServiceProfile;
use App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\InventoryStockMapper;
use App\Infrastructure\Persistence\Eloquent\Mappers\ItemMapper;
use App\Models\Item as EloquentItem;
use App\Models\ItemPhysicalProfile;
use App\Models\ItemServiceProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    public function create(Item $entity): Item
    {
        return DB::transaction(function () use ($entity) {
            $model = EloquentItem::create($entity->toPrimitives());

            $this->syncTaxes($model, $entity->getRawTaxRateIds());
            $this->syncPartners($model, $entity->getRawPartnerIds());
            $this->manageProfile($model, $entity);
            $this->manageInitialStock($model, $entity);

            return ItemMapper::toDomain($model->load($this->relations));
        });
    }

    public function update(Item $entity): Item
    {
        return DB::transaction(function () use ($entity) {
            $model = EloquentItem::findOrFail($entity->getId());
            $model->update($entity->toPrimitives());

            $this->syncTaxes($model, $entity->getRawTaxRateIds());
            $this->syncPartners($model, $entity->getRawPartnerIds());
            $this->manageProfile($model, $entity);
            $this->updateStock($model, $entity);

            return ItemMapper::toDomain($model->fresh()->load($this->relations));
        });
    }

    public function delete(int $id): bool
    {
        return EloquentItem::findOrFail($id)->delete();
    }

    private function syncTaxes(EloquentItem $model, ?array $taxIds): void
    {
        if ($taxIds !== null) {
            $this->uniqueTaxTypePerItemValidator->assert($taxIds);
            $model->taxes()->sync($taxIds);
        }
    }

    private function syncPartners(EloquentItem $model, ?array $partnerIds): void
    {
        if ($partnerIds !== null) {
            $syncData = [];
            foreach ($partnerIds as $i => $pid) {
                $syncData[$pid] = ['is_default' => $i === 0];
            }
            $model->partners()->sync($syncData);
        }
    }

    private function manageProfile(EloquentItem $model, Item $entity): void
    {
        if ($entity->getType() === 'physical' && $entity->getPhysicalProfile()) {
            $profileVO = PhysicalProfile::fromArray($entity->getPhysicalProfile());
            ItemPhysicalProfile::updateOrCreate(
                ['item_id' => $model->id],
                $profileVO->toUpdatePrimitives()
            );
        }

        if ($entity->getType() === 'service' && $entity->getServiceProfile()) {
            $profileVO = ServiceProfile::fromArray($entity->getServiceProfile());
            ItemServiceProfile::updateOrCreate(
                ['item_id' => $model->id],
                $profileVO->toUpdatePrimitives()
            );
        }
    }

    private function manageInitialStock(EloquentItem $model, Item $entity): void
    {
        if ($entity->getType() !== 'physical' || $entity->getRawQuantity() === null) {
            return;
        }

        $storeId = $this->determineStoreId($entity);

        if ($storeId) {
            $stockData = CreateInventoryStockData::fromInitialItemStock(
                storeId: (int) $storeId,
                itemId: $model->id,
                quantityOnHand: (float) $entity->getRawQuantity(),
                lastCountAt: now()->toISOString(),
            );
            $this->inventoryStockRepository->create(\App\Domain\Entities\InventoryStock\InventoryStock::create($stockData));
        }
    }

    private function updateStock(EloquentItem $model, Item $entity): void
    {
        if ($entity->getType() !== 'physical' || $entity->getRawQuantity() === null) {
            return;
        }

        $storeId = $this->determineStoreId($entity);

        if ($storeId) {
            $existingStock = $model->inventory()->where('store_id', $storeId)->first();

            if ($existingStock) {
                $stockDomain = InventoryStockMapper::toDomain($existingStock);
                $updatedStockDomain = $stockDomain->updateFrom(
                    UpdateInventoryStockData::fromArray([
                        'quantity_on_hand' => (float) $entity->getRawQuantity(),
                        'last_count_at' => now()->toISOString(),
                    ])
                );
                $this->inventoryStockRepository->update($updatedStockDomain);
            } else {
                $this->manageInitialStock($model, $entity);
            }
        }
    }

    private function determineStoreId(Item $entity): ?int
    {
        $storeId = $entity->getRawStoreId();
        if (!$storeId) {
            $storeId = Auth::user()->activeCompany->settings->default_store_id ?? null;
        }
        return $storeId;
    }
}
