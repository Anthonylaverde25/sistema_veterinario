<?php
declare(strict_types=1);
namespace App\Domain\Entities\PaymentMethods\DTOs;

final readonly class CreatePaymentMethodData
{
    public function __construct(
        public int $companyId,
        public string $name,
        public string $type,
        public ?string $description = null,
        public ?array $details = null,
        public bool $isActive = true,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            name: $data['name'],
            type: $data['type'],
            description: $data['description'] ?? null,
            details: $data['details'] ?? null,
            isActive: $data['is_active'] ?? true,
        );
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'name' => $this->name,
            'type' => $this->type,
            'description' => $this->description,
            'details' => $this->details,
            'is_active' => $this->isActive,
        ];
    }
}
