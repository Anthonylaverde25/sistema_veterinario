<?php

declare(strict_types=1);

namespace App\Domain\Entities\InventoryStock;

use App\Domain\Entities\InventoryStock\DTOs\CreateInventoryStockData;
use App\Domain\Entities\InventoryStock\DTOs\UpdateInventoryStockData;
use App\Models\InventoryStock as EloquentInventoryStock;

final class InventoryStock
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $storeId,
        private readonly int $itemId,
        private readonly float $quantityOnHand,
        private readonly float $quantityReserved,
        private readonly ?string $lastCountAt,
        private readonly ?string $storeName = null,
        private readonly ?string $itemName = null,
    ) {}

    public static function create(CreateInventoryStockData $data): self
    {
        return new self(
            id: null,
            storeId: $data->storeId,
            itemId: $data->itemId,
            quantityOnHand: $data->quantityOnHand,
            quantityReserved: $data->quantityReserved,
            lastCountAt: $data->lastCountAt,
        );
    }

    public static function createFromValues(
        int $storeId,
        int $itemId,
        float $quantityOnHand = 0,
        float $quantityReserved = 0,
        ?string $lastCountAt = null
    ): self {
        return new self(
            id: null,
            storeId: $storeId,
            itemId: $itemId,
            quantityOnHand: $quantityOnHand,
            quantityReserved: $quantityReserved,
            lastCountAt: $lastCountAt
        );
    }

    public function updateFrom(UpdateInventoryStockData $data): self
    {
        return new self(
            id: $this->id,
            storeId: $this->storeId,
            itemId: $this->itemId,
            quantityOnHand: $data->quantityOnHand ?? $this->quantityOnHand,
            quantityReserved: $data->quantityReserved ?? $this->quantityReserved,
            lastCountAt: $data->lastCountAt ?? $this->lastCountAt,
            storeName: $this->storeName,
            itemName: $this->itemName,
        );
    }

    public function withUpdatedValues(
        ?float $quantityOnHand = null,
        ?float $quantityReserved = null,
        ?string $lastCountAt = null
    ): self {
        return new self(
            id: $this->id,
            storeId: $this->storeId,
            itemId: $this->itemId,
            quantityOnHand: $quantityOnHand ?? $this->quantityOnHand,
            quantityReserved: $quantityReserved ?? $this->quantityReserved,
            lastCountAt: $lastCountAt ?? $this->lastCountAt,
            storeName: $this->storeName,
            itemName: $this->itemName
        );
    }

    public static function fromPrimitives(EloquentInventoryStock $model): self
    {
        return new self(
            id: $model->id,
            storeId: $model->store_id,
            itemId: $model->item_id,
            quantityOnHand: (float) $model->quantity_on_hand,
            quantityReserved: (float) $model->quantity_reserved,
            lastCountAt: $model->last_count_at?->toISOString(),
            storeName: $model->relationLoaded('store') && $model->store ? $model->store->name : null,
            itemName: $model->relationLoaded('item') && $model->item ? $model->item->name : null,
        );
    }

    public function toPrimitives(): array
    {
        return [
            'store_id' => $this->storeId,
            'item_id' => $this->itemId,
            'quantity_on_hand' => $this->quantityOnHand,
            'quantity_reserved' => $this->quantityReserved,
            'last_count_at' => $this->lastCountAt,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStoreId(): int
    {
        return $this->storeId;
    }

    public function getItemId(): int
    {
        return $this->itemId;
    }

    public function getQuantityOnHand(): float
    {
        return $this->quantityOnHand;
    }

    public function getQuantityReserved(): float
    {
        return $this->quantityReserved;
    }

    public function getAvailableQuantity(): float
    {
        return $this->quantityOnHand - $this->quantityReserved;
    }

    public function getLastCountAt(): ?string
    {
        return $this->lastCountAt;
    }

    public function getStoreName(): ?string
    {
        return $this->storeName;
    }

    public function getItemName(): ?string
    {
        return $this->itemName;
    }
}
