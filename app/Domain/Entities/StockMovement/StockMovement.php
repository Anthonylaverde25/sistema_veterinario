<?php

namespace App\Domain\Entities\StockMovement;

class StockMovement
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $item_id,
        public readonly ?int $batch_id,
        public readonly ?int $source_store_id,
        public readonly ?int $destination_store_id,
        public readonly float $quantity,
        public readonly \App\Domain\Enums\StockMovementType $type,
        public readonly string $reason,
        public readonly ?string $reference,
        public readonly int $user_id,
        public readonly ?string $notes,
        public readonly ?string $origin_type = null,
        public readonly ?int $origin_id = null,
        public readonly ?string $created_at = null,
    ) {}

    public static function create(\App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData $data): self
    {
        return new self(
            id: null,
            item_id: $data->item_id,
            batch_id: $data->batch_id,
            source_store_id: $data->source_store_id,
            destination_store_id: $data->destination_store_id,
            quantity: $data->quantity,
            type: $data->type,
            reason: $data->reason,
            reference: $data->reference,
            user_id: $data->user_id,
            notes: $data->notes,
            origin_type: $data->origin_type,
            origin_id: $data->origin_id
        );
    }

    public function toPrimitives(): array
    {
        return [
            'item_id' => $this->item_id,
            'batch_id' => $this->batch_id,
            'source_store_id' => $this->source_store_id,
            'destination_store_id' => $this->destination_store_id,
            'quantity' => $this->quantity,
            'type' => $this->type,
            'reason' => $this->reason,
            'reference' => $this->reference,
            'user_id' => $this->user_id,
            'notes' => $this->notes,
            'origin_type' => $this->origin_type,
            'origin_id' => $this->origin_id,
        ];
    }
}
