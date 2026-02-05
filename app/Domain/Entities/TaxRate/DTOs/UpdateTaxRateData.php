<?php
declare(strict_types=1);
namespace App\Domain\Entities\TaxRate\DTOs;

final readonly class UpdateTaxRateData
{
    public function __construct(
        public ?int $taxTypeId = null,
        public ?string $name = null,
        public ?float $percentage = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            taxTypeId: $data['tax_type_id'] ?? null,
            name: $data['name'] ?? null,
            percentage: isset($data['percentage']) ? (float) $data['percentage'] : null,
        );
    }

    public function toArray(): array
    {
        $result = [];

        if ($this->taxTypeId !== null) {
            $result['tax_type_id'] = $this->taxTypeId;
        }
        if ($this->name !== null) {
            $result['name'] = $this->name;
        }
        if ($this->percentage !== null) {
            $result['percentage'] = $this->percentage;
        }

        return $result;
    }
}
