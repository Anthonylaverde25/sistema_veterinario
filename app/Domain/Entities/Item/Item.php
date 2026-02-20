<?php

declare(strict_types=1);

namespace App\Domain\Entities\Item;

use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Domain\Entities\Item\ValueObjects\PhysicalProfile;
use App\Domain\Entities\Item\ValueObjects\ServiceProfile;
use App\Domain\Entities\TaxRate\TaxRate;
use App\Models\Item as EloquentItem;

final class Item
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly string $sku,
        private readonly string $name,
        private readonly ?string $image,
        private readonly string $type,
        private readonly int $unitId,
        private readonly ?int $categoryId,
        private readonly ?int $familyId,
        private readonly ?int $partnerId,
        private readonly float $salePrice,
        private readonly float $purchasePrice,
        private readonly bool $isActive,
        private readonly ?array $attributes,
        private readonly array $taxRates = [],
        private readonly ?PhysicalProfile $physicalProfile = null,
        private readonly ?ServiceProfile $serviceProfile = null,
        // Denormalized names for display
        private readonly ?string $unitName = null,
        private readonly ?string $categoryName = null,
        private readonly ?string $familyName = null,
        private readonly ?string $partnerName = null,
        private readonly ?\App\Domain\Entities\Category\Category $category = null,
        private readonly array $inventory = [],
    ) {
        $this->validate();
    }

    public static function create(CreateItemData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            sku: $data->sku,
            name: $data->name,
            image: $data->image,
            type: $data->type,
            unitId: $data->unitId,
            categoryId: $data->categoryId,
            familyId: $data->familyId,
            partnerId: $data->partnerId,
            salePrice: $data->salePrice,
            purchasePrice: $data->purchasePrice,
            isActive: $data->isActive,
            attributes: $data->attributes,
            physicalProfile: $data->physicalProfile,
            serviceProfile: $data->serviceProfile,
        );
    }

    public function updateFrom(UpdateItemData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            sku: $data->sku ?? $this->sku,
            name: $data->name ?? $this->name,
            image: $data->image ?? $this->image,
            type: $this->type, // Type cannot change
            unitId: $data->unitId ?? $this->unitId,
            categoryId: $data->categoryId !== null ? $data->categoryId : $this->categoryId,
            familyId: $data->familyId !== null ? $data->familyId : $this->familyId,
            partnerId: $data->partnerId !== null ? $data->partnerId : $this->partnerId,
            salePrice: $data->salePrice ?? $this->salePrice,
            purchasePrice: $data->purchasePrice ?? $this->purchasePrice,
            isActive: $data->isActive ?? $this->isActive,
            attributes: $data->attributes !== null ? $data->attributes : $this->attributes,
            taxRates: $this->taxRates,
            physicalProfile: $this->physicalProfile,
            serviceProfile: $this->serviceProfile,
            unitName: $this->unitName,
            categoryName: $this->categoryName,
            familyName: $this->familyName,
            partnerName: $this->partnerName,
            category: $this->category,
            inventory: $this->inventory,
        );
    }

    public static function fromPrimitives(EloquentItem $model): self
    {
        $physicalProfile = null;
        if ($model->relationLoaded('physicalProfile') && $model->physicalProfile) {
            $p = $model->physicalProfile;
            $physicalProfile = PhysicalProfile::fromArray([
                'barcode' => $p->barcode,
                'weight' => $p->weight ? (float) $p->weight : null,
                'dimension_length' => $p->dimension_length ? (float) $p->dimension_length : null,
                'dimension_width' => $p->dimension_width ? (float) $p->dimension_width : null,
                'dimension_height' => $p->dimension_height ? (float) $p->dimension_height : null,
                'dimension_unit' => $p->dimension_unit,
                'is_inventoriable' => (bool) $p->is_inventoriable,
            ]);
        }

        $serviceProfile = null;
        if ($model->relationLoaded('serviceProfile') && $model->serviceProfile) {
            $s = $model->serviceProfile;
            $serviceProfile = ServiceProfile::fromArray([
                'estimated_time' => $s->estimated_time,
                'req_scheduling' => (bool) $s->req_scheduling,
            ]);
        }

        return new self(
            id: $model->id,
            companyId: $model->company_id,
            sku: $model->sku,
            name: $model->name,
            image: $model->image,
            type: $model->type,
            unitId: $model->unit_id,
            categoryId: $model->category_id,
            familyId: $model->family_id,
            partnerId: $model->partner_id,
            salePrice: (float) $model->sale_price,
            purchasePrice: (float) $model->purchase_price,
            isActive: (bool) $model->is_active,
            attributes: $model->attributes,
            taxRates: $model->relationLoaded('taxes')
            ? $model->taxes->map(fn($tr) => TaxRate::fromPrimitives($tr))->toArray()
            : [],
            physicalProfile: $physicalProfile,
            serviceProfile: $serviceProfile,
            unitName: $model->relationLoaded('unit') && $model->unit ? $model->unit->name : null,
            categoryName: $model->relationLoaded('category') && $model->category ? $model->category->name : null,
            familyName: $model->relationLoaded('family') && $model->family ? $model->family->name : null,
            partnerName: $model->relationLoaded('partner') && $model->partner ? $model->partner->name : null,
            category: $model->relationLoaded('category') && $model->category
            ? \App\Domain\Entities\Category\Category::fromPrimitives($model->category)
            : null,
            inventory: $model->relationLoaded('inventory')
            ? $model->inventory->map(fn($s) => \App\Domain\Entities\InventoryStock\InventoryStock::fromPrimitives($s))->toArray()
            : [],
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'sku' => $this->sku,
            'name' => $this->name,
            'image' => $this->image,
            'type' => $this->type,
            'unit_id' => $this->unitId,
            'category_id' => $this->categoryId,
            'family_id' => $this->familyId,
            'partner_id' => $this->partnerId,
            'sale_price' => $this->salePrice,
            'purchase_price' => $this->purchasePrice,
            'is_active' => $this->isActive,
            'attributes' => $this->attributes,
        ];
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getCompanyId(): int
    {
        return $this->companyId;
    }
    public function getSku(): string
    {
        return $this->sku;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getImage(): ?string
    {
        return $this->image;
    }
    public function getType(): string
    {
        return $this->type;
    }
    public function getUnitId(): int
    {
        return $this->unitId;
    }
    public function getCategoryId(): ?int
    {
        return $this->categoryId;
    }
    public function getFamilyId(): ?int
    {
        return $this->familyId;
    }
    public function getPartnerId(): ?int
    {
        return $this->partnerId;
    }
    public function getSalePrice(): float
    {
        return $this->salePrice;
    }
    public function getPurchasePrice(): float
    {
        return $this->purchasePrice;
    }
    public function isActive(): bool
    {
        return $this->isActive;
    }
    public function getAttributes(): ?array
    {
        return $this->attributes;
    }
    public function getTaxRates(): array
    {
        return $this->taxRates;
    }
    public function getPhysicalProfile(): ?array
    {
        return $this->physicalProfile?->toArray();
    }
    public function getServiceProfile(): ?array
    {
        return $this->serviceProfile?->toArray();
    }
    public function getUnitName(): ?string
    {
        return $this->unitName;
    }
    public function getCategoryName(): ?string
    {
        return $this->categoryName;
    }
    public function getFamilyName(): ?string
    {
        return $this->familyName;
    }
    public function getPartnerName(): ?string
    {
        return $this->partnerName;
    }

    public function getCategory(): ?\App\Domain\Entities\Category\Category
    {
        return $this->category;
    }

    public function getInventory(): array
    {
        return $this->inventory;
    }

    public function getTotalStock(): float
    {
        return array_reduce($this->inventory, fn($carry, $stock) => $carry + $stock->getAvailableQuantity(), 0.0);
    }

    private function validate(): void
    {
        if (empty($this->sku)) {
            throw new \InvalidArgumentException('SKU is required');
        }
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }
        if (!in_array($this->type, ['physical', 'service'])) {
            throw new \InvalidArgumentException('Type must be physical or service');
        }
    }
}
