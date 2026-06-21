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
        private readonly ?\App\Domain\Entities\Category\Category $category = null,
        private readonly array $inventory = [],
        private readonly ?float $totalStock = null,
        private readonly array $partners = [],
        private readonly ?array $rawTaxRateIds = null,
        private readonly ?array $rawPartnerIds = null,
        private readonly ?float $rawQuantity = null,
        private readonly ?int $rawStoreId = null,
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
            salePrice: $data->salePrice,
            purchasePrice: $data->purchasePrice,
            isActive: $data->isActive,
            attributes: $data->attributes,
            physicalProfile: $data->physicalProfile,
            serviceProfile: $data->serviceProfile,
            totalStock: null,
            rawTaxRateIds: $data->taxRateIds ?? null,
            rawPartnerIds: $data->partnerIds ?? null,
            rawQuantity: $data->quantity ?? null,
            rawStoreId: $data->storeId ?? null,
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
            salePrice: $data->salePrice ?? $this->salePrice,
            purchasePrice: $data->purchasePrice ?? $this->purchasePrice,
            isActive: $data->isActive ?? $this->isActive,
            attributes: $data->attributes !== null ? $data->attributes : $this->attributes,
            taxRates: $this->taxRates,
            physicalProfile: $data->physicalProfile ?? $this->physicalProfile,
            serviceProfile: $data->serviceProfile ?? $this->serviceProfile,
            unitName: $this->unitName,
            categoryName: $this->categoryName,
            familyName: $this->familyName,
            category: $this->category,
            inventory: $this->inventory,
            totalStock: $this->totalStock,
            partners: $this->partners,
            rawTaxRateIds: $data->taxRateIds ?? null,
            rawPartnerIds: $data->partnerIds ?? null,
            rawQuantity: $data->quantity ?? null,
            rawStoreId: $data->storeId ?? null,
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
                'has_batches' => (bool) $p->has_batches,
                'has_serials' => (bool) $p->has_serials,
                'stock_min' => $p->stock_min ? (float) $p->stock_min : null,
                'has_stock_alert' => (bool) $p->has_stock_alert,
                'procurement_type' => $p->procurement_type,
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
            salePrice: (float) $model->sale_price,
            purchasePrice: (float) $model->purchase_price,
            isActive: (bool) $model->is_active,
            attributes: $model->attributes,
            taxRates: $model->relationLoaded('taxes')
            ? $model->taxes->map(fn ($tr) => TaxRate::fromPrimitives($tr))->toArray()
            : [],
            physicalProfile: $physicalProfile,
            serviceProfile: $serviceProfile,
            unitName: $model->relationLoaded('unit') && $model->unit ? $model->unit->name : null,
            categoryName: $model->relationLoaded('category') && $model->category ? $model->category->name : null,
            familyName: $model->relationLoaded('family') && $model->family ? $model->family->name : null,
            category: $model->relationLoaded('category') && $model->category
            ? \App\Domain\Entities\Category\Category::fromPrimitives($model->category)
            : null,
            inventory: $model->relationLoaded('inventory')
            ? $model->inventory->map(fn ($s) => \App\Domain\Entities\InventoryStock\InventoryStock::fromPrimitives($s))->toArray()
            : [],
            totalStock: $model->total_stock !== null ? (float) $model->total_stock : null,
            partners: $model->relationLoaded('partners')
            ? $model->partners->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'is_default' => (bool) $p->pivot->is_default,
            ])->toArray()
            : [],
            rawTaxRateIds: null,
            rawPartnerIds: null,
            rawQuantity: null,
            rawStoreId: null,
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
        $default = collect($this->partners)->firstWhere('is_default', true);

        return $default ? $default['id'] : null;
    }

    public function getPartnerName(): ?string
    {
        $default = collect($this->partners)->firstWhere('is_default', true);

        return $default ? $default['name'] : null;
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

    public function getPartners(): array
    {
        return $this->partners;
    }

    public function getCategory(): ?\App\Domain\Entities\Category\Category
    {
        return $this->category;
    }

    public function getRawTaxRateIds(): ?array
    {
        return $this->rawTaxRateIds;
    }

    public function getRawPartnerIds(): ?array
    {
        return $this->rawPartnerIds;
    }

    public function getRawQuantity(): ?float
    {
        return $this->rawQuantity;
    }

    public function getRawStoreId(): ?int
    {
        return $this->rawStoreId;
    }

    public function getInventory(): array
    {
        return $this->inventory;
    }

    public function getTotalStock(): float
    {
        if ($this->totalStock !== null) {
            return $this->totalStock;
        }

        return array_reduce($this->inventory, fn ($carry, $stock) => $carry + $stock->getQuantityOnHand(), 0.0);
    }

    private function validate(): void
    {
        if (empty($this->sku)) {
            throw new \InvalidArgumentException('SKU is required');
        }
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }
        if (! in_array($this->type, ['physical', 'service'])) {
            throw new \InvalidArgumentException('Type must be physical or service');
        }
    }
}
