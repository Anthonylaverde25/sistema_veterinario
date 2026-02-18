<?php

namespace App\Domain\Entities\Unit\DTOs;

class CreateUnitData
{
    public function __construct(
        public readonly int $companyId,
        public readonly int $unitTypeId,
        public readonly string $code,
        public readonly string $name,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            unitTypeId: $data['unit_type_id'],
            code: $data['code'],
            name: $data['name'],
        );
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'unit_type_id' => $this->unitTypeId,
            'code' => $this->code,
            'name' => $this->name,
        ];
    }
}
