<?php

namespace App\Domain\Entities\CashRegister\DTOs;

class CloseSessionData
{
    public function __construct(
        public readonly ?float $closing_balance_real = null,
        public readonly ?string $notes = null
    ) {}
}
