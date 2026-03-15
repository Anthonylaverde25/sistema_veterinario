<?php

declare(strict_types=1);

namespace App\Domain\Entities\PaymentMethods;

use App\Domain\Entities\PaymentMethods\DTOs\CreatePaymentMethodData;
use App\Domain\Entities\PaymentMethods\DTOs\UpdatePaymentMethodData;
use App\Models\PaymentMethod as EloquentPaymentMethod;

final class PaymentMethod
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly string $name,
        private readonly string $type,
        private readonly ?string $description,
        private readonly ?array $details,
        private readonly bool $isActive
    ) {
        $this->validate();
    }

    public static function create(CreatePaymentMethodData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            name: $data->name,
            type: $data->type,
            description: $data->description,
            details: $data->details,
            isActive: $data->isActive
        );
    }

    public function updateFrom(UpdatePaymentMethodData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            name: $data->name ?? $this->name,
            type: $data->type ?? $this->type,
            description: $data->description ?? $this->description,
            details: $data->details ?? $this->details,
            isActive: $data->isActive ?? $this->isActive
        );
    }

    public static function fromPrimitives(EloquentPaymentMethod $paymentMethod): self
    {
        return new self(
            id: $paymentMethod->id,
            companyId: $paymentMethod->company_id,
            name: $paymentMethod->name,
            type: $paymentMethod->type,
            description: $paymentMethod->description,
            details: $paymentMethod->details,
            isActive: $paymentMethod->is_active
        );
    }

    public function toPrimitives(): array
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

    public function toEntity(): EloquentPaymentMethod
    {
        return EloquentPaymentMethod::fromPrimitives($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDetails(): ?array
    {
        return $this->details;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    private function validate()
    {
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }

        if (empty($this->type)) {
            throw new \InvalidArgumentException('Type is required');
        }
    }
}
