<?php

namespace App\Domain\Entities\Item\DTOs;

class CreateItemData
{
    public function __construct(
        public readonly int $companyId,
        public readonly string $sku,
        public readonly string $name,
        public readonly string $type,
        public readonly int $unitId,
        public readonly ?int $categoryId = null,
        public readonly ?int $familyId = null,
        public readonly float $salePrice = 0,
        public readonly float $purchasePrice = 0,
        public readonly bool $isActive = true,
        public readonly ?array $attributes = null,
        public readonly array $taxRateIds = [],
        public readonly ?array $physicalProfile = null,
        public readonly ?array $serviceProfile = null,
        // Optional initial stock (physical items only)
        public readonly ?int $storeId = null,
        public readonly ?float $quantity = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            sku: $data['sku'],
            name: $data['name'],
            type: $data['type'],
            unitId: $data['unit_id'],
            categoryId: $data['category_id'] ?? null,
            familyId: $data['family_id'] ?? null,
            salePrice: $data['sale_price'] ?? 0,
            purchasePrice: $data['purchase_price'] ?? 0,
            isActive: $data['is_active'] ?? true,
            attributes: $data['attributes'] ?? null,
            taxRateIds: $data['tax_rate_ids'] ?? [],
            physicalProfile: $data['physical_profile'] ?? null,
            serviceProfile: $data['service_profile'] ?? null,
            storeId: $data['store_id'] ?? null,
            quantity: $data['quantity'] ?? null,
        );
    }
}
