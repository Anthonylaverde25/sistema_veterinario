<?php

namespace App\Domain\Entities\Item\DTOs;

class UpdateItemData
{
    public function __construct(
        public readonly ?string $sku = null,
        public readonly ?string $name = null,
        public readonly ?int $unitId = null,
        public readonly ?int $categoryId = null,
        public readonly ?int $familyId = null,
        public readonly ?float $salePrice = null,
        public readonly ?float $purchasePrice = null,
        public readonly ?bool $isActive = null,
        public readonly ?array $attributes = null,
        public readonly ?array $taxRateIds = null,
        public readonly ?array $physicalProfile = null,
        public readonly ?array $serviceProfile = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            sku: $data['sku'] ?? null,
            name: $data['name'] ?? null,
            unitId: $data['unit_id'] ?? null,
            categoryId: $data['category_id'] ?? null,
            familyId: $data['family_id'] ?? null,
            salePrice: $data['sale_price'] ?? null,
            purchasePrice: $data['purchase_price'] ?? null,
            isActive: $data['is_active'] ?? null,
            attributes: $data['attributes'] ?? null,
            taxRateIds: $data['tax_rate_ids'] ?? null,
            physicalProfile: $data['physical_profile'] ?? null,
            serviceProfile: $data['service_profile'] ?? null,
        );
    }
}
