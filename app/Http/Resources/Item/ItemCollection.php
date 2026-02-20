<?php

namespace App\Http\Resources\Item;

use App\Http\Resources\TaxRate\TaxRateResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Storage;

class ItemCollection extends ResourceCollection
{
    public static $wrap = 'items';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($item) {
            return [
                'id' => $item->getId(),
                'sku' => $item->getSku(),
                'name' => $item->getName(),
                'image' => $item->getImage() ? asset(Storage::url($item->getImage())) : null,
                'type' => $item->getType(),
                'unit_name' => $item->getUnitName(),
                'partner_id' => $item->getPartnerId(),
                'partner_name' => $item->getPartnerName(),
                // 'category_name' => $item->getCategoryName(),
                'category' => $item->getCategory() ? new \App\Http\Resources\Category\CategoryResource($item->getCategory()) : null,
                'sale_price' => $item->getSalePrice(),
                'total_stock' => $item->getTotalStock(),
                'is_active' => $item->isActive(),
                'tax_rates' => TaxRateResource::collection(collect($item->getTaxRates())),
                'inventory' => \App\Http\Resources\InventoryStock\InventoryStockResource::collection(collect($item->getInventory())),
            ];
        })->toArray();
    }
}
