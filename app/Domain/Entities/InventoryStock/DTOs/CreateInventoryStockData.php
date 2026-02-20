<?php
namespace App\Domain\Entities\InventoryStock\DTOs;
class CreateInventoryStockData
{
    public function __construct(
        public readonly int $storeId,
        public readonly int $itemId,
        public readonly float $quantityOnHand = 0,
        public readonly float $quantityReserved = 0,
        public readonly ?string $lastCountAt = null,
    ) {
    }
    public static function fromArray(array $data): self
    {
        return new self(
            storeId: $data['store_id'],
            itemId: $data['item_id'],
            quantityOnHand: $data['quantity_on_hand'] ?? 0,
            quantityReserved: $data['quantity_reserved'] ?? 0,
            lastCountAt: $data['last_count_at'] ?? null,
        );
    }

    public static function fromInitialItemStock(
        int $storeId,
        int $itemId,
        float $quantityOnHand,
        ?string $lastCountAt = null,
    ): self {
        return new self(
            storeId: $storeId,
            itemId: $itemId,
            quantityOnHand: $quantityOnHand,
            quantityReserved: 0,
            lastCountAt: $lastCountAt,
        );
    }
}
