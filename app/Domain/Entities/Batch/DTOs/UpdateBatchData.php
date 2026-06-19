<?php

namespace App\Domain\Entities\Batch\DTOs;

class UpdateBatchData
{
    public function __construct(
        public readonly ?string $supplier_batch_number,
        public readonly ?string $manufactured_date,
        public readonly ?string $expiry_date,
        public readonly string $status,
    ) {}
}
