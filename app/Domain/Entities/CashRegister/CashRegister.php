<?php

namespace App\Domain\Entities\CashRegister;

class CashRegister
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $company_id,
        public readonly string $name,
        public readonly string $status
    ) {}

    public static function fromPrimitives(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            company_id: $data['company_id'],
            name: $data['name'],
            status: $data['status'] ?? 'active'
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'name' => $this->name,
            'status' => $this->status,
        ];
    }
}
