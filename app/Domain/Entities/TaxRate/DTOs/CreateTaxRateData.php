<?php
declare(strict_types=1);
namespace App\Domain\Entities\TaxRate\DTOs;

final readonly class CreateTaxRateData
{
    public function __construct(
        public int $companyId,
        public int $taxTypeId,
        public string $name,
        public float $percentage,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            taxTypeId: $data['tax_type_id'],
            name: $data['name'],
            percentage: (float) $data['percentage'],
        );
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'tax_type_id' => $this->taxTypeId,
            'name' => $this->name,
            'percentage' => $this->percentage,
        ];
    }
}
