<?php

namespace App\Domain\Entities\Document\DTOs;

class RecordPaymentData
{
    public function __construct(
        public readonly float $amount,
        public readonly string $payment_date,
        public readonly ?int $payment_method_id = null,
        public readonly ?string $reference = null,
        public readonly ?string $notes = null
    ) {
    }
}
