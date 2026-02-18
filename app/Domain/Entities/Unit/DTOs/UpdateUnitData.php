<?php

namespace App\Domain\Entities\Unit\DTOs;

class UpdateUnitData
{
    public function __construct(
        public readonly ?int $unitTypeId,
        public readonly ?string $code,
        public readonly ?string $name,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            unitTypeId: $data['unit_type_id'] ?? null,
            code: $data['code'] ?? null,
            name: $data['name'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'unit_type_id' => $this->unitTypeId,
            'code' => $this->code,
            'name' => $this->name,
        ], fn($value) => !is_null($value));
    }
}
