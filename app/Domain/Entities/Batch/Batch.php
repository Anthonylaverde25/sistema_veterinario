<?php

namespace App\Domain\Entities\Batch;

class Batch
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $item_id,
        public readonly string $internal_batch_number,
        public readonly ?string $supplier_batch_number,
        public readonly ?int $partner_id,
        public readonly ?string $manufactured_date,
        public readonly ?string $expiry_date,
        public readonly string $status,
        public readonly ?array $attributes = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?string $item_name = null,
        public readonly ?string $item_sku = null,
        public readonly ?float $current_stock = null,
        public readonly ?string $partner_name = null,
        public readonly ?string $item_procurement_type = null,
    ) {}
}
