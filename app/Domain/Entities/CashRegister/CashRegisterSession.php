<?php

namespace App\Domain\Entities\CashRegister;

class CashRegisterSession
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $cash_register_id,
        public readonly int $opened_by_id,
        public readonly ?int $closed_by_id,
        public readonly string $opened_at,
        public readonly ?string $closed_at,
        public readonly float $opening_balance,
        public readonly ?float $closing_balance_real,
        public readonly string $status,
        public readonly ?string $notes
    ) {}

    public static function fromPrimitives(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            cash_register_id: $data['cash_register_id'],
            opened_by_id: $data['opened_by_id'],
            closed_by_id: $data['closed_by_id'] ?? null,
            opened_at: $data['opened_at'],
            closed_at: $data['closed_at'] ?? null,
            opening_balance: (float) $data['opening_balance'],
            closing_balance_real: isset($data['closing_balance_real']) ? (float) $data['closing_balance_real'] : null,
            status: $data['status'] ?? 'open',
            notes: $data['notes'] ?? null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'cash_register_id' => $this->cash_register_id,
            'opened_by_id' => $this->opened_by_id,
            'closed_by_id' => $this->closed_by_id,
            'opened_at' => $this->opened_at,
            'closed_at' => $this->closed_at,
            'opening_balance' => $this->opening_balance,
            'closing_balance_real' => $this->closing_balance_real,
            'status' => $this->status,
            'notes' => $this->notes,
        ];
    }
}
