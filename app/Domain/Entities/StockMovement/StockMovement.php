<?php

namespace App\Domain\Entities\StockMovement;

class StockMovement
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $item_id,
        public readonly ?int $source_store_id,
        public readonly ?int $destination_store_id,
        public readonly float $quantity,
        public readonly \App\Domain\Enums\StockMovementType $type,
        public readonly string $reason,
        public readonly ?string $reference,
        public readonly int $user_id,
        public readonly ?string $notes,
        public readonly ?string $created_at = null,
    ) {
    }
}
