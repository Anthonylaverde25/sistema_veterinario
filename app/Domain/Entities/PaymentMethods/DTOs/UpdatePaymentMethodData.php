<?php
declare(strict_types=1);
namespace App\Domain\Entities\PaymentMethods\DTOs;

final readonly class UpdatePaymentMethodData
{
    public function __construct(
        public ?string $name = null,
        public ?string $type = null,
        public ?string $description = null,
        public ?array $details = null,
        public ?bool $isActive = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            type: $data['type'] ?? null,
            description: $data['description'] ?? null,
            details: $data['details'] ?? null,
            isActive: $data['is_active'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'type' => $this->type,
            'description' => $this->description,
            'details' => $this->details,
            'is_active' => $this->isActive,
        ], fn($value) => !is_null($value));
    }
}
