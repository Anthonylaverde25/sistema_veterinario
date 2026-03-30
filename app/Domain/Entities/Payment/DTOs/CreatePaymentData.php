<?php

namespace App\Domain\Entities\Payment\DTOs;

class CreatePaymentData
{
    /**
     * @param  array|null  $allocations  Array of ['document_id' => int, 'amount' => float]
     */
    public function __construct(
        public readonly float $amount,
        public readonly string $payment_date,
        public readonly ?int $payment_method_id = null,
        public readonly ?string $reference = null,
        public readonly ?string $notes = null,
        public readonly ?array $allocations = null
    ) {}
}
