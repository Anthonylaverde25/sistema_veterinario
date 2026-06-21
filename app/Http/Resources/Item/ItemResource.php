<?php

namespace App\Http\Resources\Item;

use App\Domain\Entities\Item\Item;
use App\Http\Resources\InventoryStock\InventoryStockResource;
use App\Http\Resources\TaxRate\TaxRateResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ItemResource extends JsonResource
{
    public static $wrap = 'item';

    public function toArray(Request $request): array
    {
        /** @var Item $item */
        $item = $this->resource;
        $category = $item->getCategory();
        $hasSubcategory = $category && $category->getParentId() !== null;
        $resolvedCategoryId = $hasSubcategory ? $category->getParentId() : $item->getCategoryId();
        $resolvedCategoryName = $hasSubcategory ? $category->getParentName() : $item->getCategoryName();

        $data = [
            'id' => $item->getId(),
            'company_id' => $item->getCompanyId(),
            'sku' => $item->getSku(),
            'name' => $item->getName(),
            'image' => $item->getImage() ? asset(Storage::url($item->getImage())) : null,
            'type' => $item->getType(),
            'unit_id' => $item->getUnitId(),
            'unit_name' => $item->getUnitName(),
            'category_id' => $resolvedCategoryId,
            'category_name' => $resolvedCategoryName,
            'subcategory_id' => $hasSubcategory ? $category->getId() : null,
            'subcategory_name' => $hasSubcategory ? $category->getName() : null,
            'family_id' => $item->getFamilyId(),
            'family_name' => $item->getFamilyName(),
            'partner_id' => $item->getPartnerId(),
            'partner_name' => $item->getPartnerName(),
            'partners' => array_map(fn ($p) => [
                'id' => $p['id'],
                'name' => $p['name'],
                'is_default' => $p['is_default'],
            ], $item->getPartners()),
            'sale_price' => $item->getSalePrice(),
            'purchase_price' => $item->getPurchasePrice(),
            'is_active' => $item->isActive(),
            'attributes' => $item->getAttributes(),
            'tax_rates' => TaxRateResource::collection(collect($item->getTaxRates())),
            'total_stock' => $item->getTotalStock(),
            'stock_min' => $item->getType() === 'physical' && $item->getPhysicalProfile() ? (float) ($item->getPhysicalProfile()['stock_min'] ?? 0) : null,
            'inventory' => InventoryStockResource::collection(collect($item->getInventory())),
        ];

        // Include profile based on type
        if ($item->getType() === 'physical') {
            $physicalProfile = $item->getPhysicalProfile();
            if ($physicalProfile && isset($physicalProfile['stock_min'])) {
                $physicalProfile['stock_min'] = (float) $physicalProfile['stock_min'];
            }
            if ($physicalProfile && isset($physicalProfile['has_stock_alert'])) {
                $physicalProfile['has_stock_alert'] = (bool) $physicalProfile['has_stock_alert'];
            }
            if ($physicalProfile && isset($physicalProfile['has_batches'])) {
                $physicalProfile['has_batches'] = (bool) $physicalProfile['has_batches'];
            }
            if ($physicalProfile && isset($physicalProfile['has_serials'])) {
                $physicalProfile['has_serials'] = (bool) $physicalProfile['has_serials'];
            }
            $data['physical_profile'] = $physicalProfile;
        } else {
            $data['service_profile'] = $item->getServiceProfile();
        }

        return $data;
    }
}
