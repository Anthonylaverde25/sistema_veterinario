<?php
namespace App\Domain\Entities\InventoryStock\DTOs;
class UpdateInventoryStockData
{
    public function __construct(
        public readonly ?float $quantityOnHand = null,
        public readonly ?float $quantityReserved = null,
        public readonly ?string $lastCountAt = null,
    ) {
    }
    public static function fromArray(array $data): self
    {
        return new self(
            quantityOnHand: $data['quantity_on_hand'] ?? null,
            quantityReserved: $data['quantity_reserved'] ?? null,
            lastCountAt: $data['last_count_at'] ?? null,
        );
    }
}
