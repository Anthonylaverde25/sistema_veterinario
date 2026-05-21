<?php

namespace App\Domain\Entities\CashRegister\DTOs;

class CreateMovementData
{
    public function __construct(
        public readonly float $amount,
        public readonly string $direction, // 'in' or 'out'
        public readonly string $type, // 'deposit', 'withdrawal', 'payment', 'refund'
        public readonly ?int $payment_id = null,
        public readonly ?int $payment_method_id = null,
        public readonly ?string $notes = null
    ) {}
}
