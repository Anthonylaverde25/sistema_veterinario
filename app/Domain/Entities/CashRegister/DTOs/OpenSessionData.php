<?php

namespace App\Domain\Entities\CashRegister\DTOs;

class OpenSessionData
{
    public function __construct(
        public readonly int $cash_register_id,
        public readonly ?string $notes = null
    ) {}
}
