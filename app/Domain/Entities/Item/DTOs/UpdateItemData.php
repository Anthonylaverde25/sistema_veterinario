<?php

namespace App\Domain\Entities\Item\DTOs;

use App\Domain\Entities\Item\ValueObjects\PhysicalProfile;
use App\Domain\Entities\Item\ValueObjects\ServiceProfile;

class UpdateItemData
{
    public function __construct(
        public readonly ?string $sku = null,
        public readonly ?string $name = null,
        public readonly ?string $image = null,
        public readonly ?int $unitId = null,
        public readonly ?int $categoryId = null,
        public readonly ?int $familyId = null,
        public readonly ?int $partnerId = null,
        public readonly ?float $salePrice = null,
        public readonly ?float $purchasePrice = null,
        public readonly ?bool $isActive = null,
        public readonly ?array $attributes = null,
        public readonly ?array $taxRateIds = null,
        public readonly ?PhysicalProfile $physicalProfile = null,
        public readonly ?ServiceProfile $serviceProfile = null,
        public readonly ?int $storeId = null,
        public readonly ?float $quantity = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            sku: $data['sku'] ?? null,
            name: $data['name'] ?? null,
            image: $data['image'] ?? null,
            unitId: $data['unit_id'] ?? null,
            categoryId: $data['category_id'] ?? null,
            familyId: $data['family_id'] ?? null,
            partnerId: $data['partner_id'] ?? null,
            salePrice: $data['sale_price'] ?? null,
            purchasePrice: $data['purchase_price'] ?? null,
            isActive: $data['is_active'] ?? null,
            attributes: $data['attributes'] ?? null,
            taxRateIds: $data['tax_rate_ids'] ?? null,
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
