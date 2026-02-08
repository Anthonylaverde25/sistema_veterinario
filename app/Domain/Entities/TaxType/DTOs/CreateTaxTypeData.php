<?php
declare(strict_types=1);
namespace App\Domain\Entities\TaxType\DTOs;

final readonly class CreateTaxTypeData
{
    public function __construct(
        public int $companyId,
        public string $name,
        public string $code,
        public string $description,
        public bool $isActive = true,
        public \App\Enums\TaxOperation $operation = \App\Enums\TaxOperation::ADD,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            name: $data['name'],
            code: $data['code'],
            description: $data['description'],
            isActive: $data['is_active'] ?? true,
            operation: isset($data['operation'])
            ? \App\Enums\TaxOperation::tryFrom($data['operation']) ?? \App\Enums\TaxOperation::ADD
            : \App\Enums\TaxOperation::ADD,
        );
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'operation' => $this->operation->value,
        ];
    }
}
