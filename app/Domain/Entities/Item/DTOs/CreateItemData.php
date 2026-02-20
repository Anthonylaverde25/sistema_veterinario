<?php

namespace App\Domain\Entities\Item\DTOs;

use App\Domain\Entities\Item\ValueObjects\PhysicalProfile;
use App\Domain\Entities\Item\ValueObjects\ServiceProfile;

class CreateItemData
{
    public function __construct(
        public readonly int $companyId,
        public readonly string $sku,
        public readonly string $name,
        public readonly string $type,
        public readonly int $unitId,
        public readonly ?string $image = null,
        public readonly ?int $categoryId = null,
        public readonly ?int $familyId = null,
        public readonly ?int $partnerId = null,
        public readonly float $salePrice = 0,
        public readonly float $purchasePrice = 0,
        public readonly bool $isActive = true,
        public readonly ?array $attributes = null,
        public readonly array $taxRateIds = [],
        public readonly ?PhysicalProfile $physicalProfile = null,
        public readonly ?ServiceProfile $serviceProfile = null,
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
            image: $data['image'] ?? null,
            type: $data['type'],
            unitId: $data['unit_id'],
            categoryId: $data['category_id'] ?? null,
            familyId: $data['family_id'] ?? null,
            partnerId: $data['partner_id'] ?? null,
            salePrice: $data['sale_price'] ?? 0,
            purchasePrice: $data['purchase_price'] ?? 0,
            isActive: $data['is_active'] ?? true,
            attributes: $data['attributes'] ?? null,
            taxRateIds: $data['tax_rate_ids'] ?? [],
            physicalProfile: isset($data['physical_profile']) && is_array($data['physical_profile']) && $data['physical_profile'] !== []
                ? PhysicalProfile::fromArray($data['physical_profile'])
                : null,
            serviceProfile: isset($data['service_profile']) && is_array($data['service_profile']) && $data['service_profile'] !== []
                ? ServiceProfile::fromArray($data['service_profile'])
                : null,
            storeId: $data['store_id'] ?? null,
            quantity: $data['quantity'] ?? null,
        );
    }
}
