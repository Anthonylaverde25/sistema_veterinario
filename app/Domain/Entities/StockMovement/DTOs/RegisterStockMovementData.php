<?php

namespace App\Domain\Entities\StockMovement\DTOs;

class RegisterStockMovementData
{
    public function __construct(
        public readonly int $item_id,
        public readonly ?int $batch_id = null,
        public readonly ?int $source_store_id = null,
        public readonly ?int $destination_store_id = null,
        public readonly float $quantity = 0.0,
        public readonly ?\App\Domain\Enums\StockMovementType $type = null,
        public readonly string $reason = '',
        public readonly ?string $reference = null,
        public readonly int $user_id = 0,
        public readonly ?string $notes = null,
        public readonly ?string $origin_type = null,
        public readonly ?int $origin_id = null,
        public readonly ?array $serial_numbers = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            item_id: $data['item_id'],
            batch_id: $data['batch_id'] ?? null,
            source_store_id: $data['source_store_id'] ?? null,
            destination_store_id: $data['destination_store_id'] ?? null,
            quantity: (float) $data['quantity'],
            type: \App\Domain\Enums\StockMovementType::from($data['type']),
            reason: $data['reason'],
            reference: $data['reference'] ?? null,
            user_id: $data['user_id'],
            notes: $data['notes'] ?? null,
            origin_type: $data['origin_type'] ?? null,
            origin_id: $data['origin_id'] ?? null,
            serial_numbers: $data['serial_numbers'] ?? null,
        );
    }
}
