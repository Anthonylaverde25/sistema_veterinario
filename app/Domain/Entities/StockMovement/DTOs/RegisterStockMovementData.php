<?php

namespace App\Domain\Entities\StockMovement\DTOs;

class RegisterStockMovementData
{
    public function __construct(
        public readonly int $item_id,
        public readonly ?int $source_store_id,
        public readonly ?int $destination_store_id,
        public readonly float $quantity,
        public readonly \App\Domain\Enums\StockMovementType $type,
        public readonly string $reason,
        public readonly ?string $reference,
        public readonly int $user_id,
        public readonly ?string $notes,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            item_id: $data['item_id'],
            source_store_id: $data['source_store_id'] ?? null,
            destination_store_id: $data['destination_store_id'] ?? null,
            quantity: (float) $data['quantity'],
            type: \App\Domain\Enums\StockMovementType::from($data['type']),
            reason: $data['reason'],
            reference: $data['reference'] ?? null,
            user_id: $data['user_id'],
            notes: $data['notes'] ?? null,
        );
    }
}
