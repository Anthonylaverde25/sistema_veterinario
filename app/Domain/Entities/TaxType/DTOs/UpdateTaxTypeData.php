<?php
declare(strict_types=1);
namespace App\Domain\Entities\TaxType\DTOs;

final readonly class UpdateTaxTypeData
{
    public function __construct(
        public ?string $name = null,
        public ?string $code = null,
        public ?string $description = null,
        public ?bool $isActive = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            code: $data['code'] ?? null,
            description: $data['description'] ?? null,
            isActive: $data['is_active'] ?? null,
        );
    }

    public function toArray(): array
    {
        $result = [];

        if ($this->name !== null) {
            $result['name'] = $this->name;
        }
        if ($this->code !== null) {
            $result['code'] = $this->code;
        }
        if ($this->description !== null) {
            $result['description'] = $this->description;
        }
        if ($this->isActive !== null) {
            $result['is_active'] = $this->isActive;
        }

        return $result;
    }
}
