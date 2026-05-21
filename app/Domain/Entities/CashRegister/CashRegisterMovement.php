<?php

namespace App\Domain\Entities\CashRegister;

class CashRegisterMovement
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $cash_register_session_id,
        public readonly float $amount,
        public readonly string $direction,
        public readonly string $type,
        public readonly ?int $payment_id,
        public readonly ?int $payment_method_id,
        public readonly ?string $notes,
        public readonly int $created_by,
        public readonly bool $checked = false
    ) {}

    public static function fromPrimitives(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            cash_register_session_id: $data['cash_register_session_id'],
            amount: (float) $data['amount'],
            direction: $data['direction'],
            type: $data['type'],
            payment_id: $data['payment_id'] ?? null,
            payment_method_id: $data['payment_method_id'] ?? null,
            notes: $data['notes'] ?? null,
            created_by: $data['created_by'],
            checked: (bool) ($data['checked'] ?? false)
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'cash_register_session_id' => $this->cash_register_session_id,
            'amount' => $this->amount,
            'direction' => $this->direction,
            'type' => $this->type,
            'payment_id' => $this->payment_id,
            'payment_method_id' => $this->payment_method_id,
            'notes' => $this->notes,
            'created_by' => $this->created_by,
            'checked' => $this->checked,
        ];
    }
}
