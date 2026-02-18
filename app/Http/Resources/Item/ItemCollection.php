<?php

namespace App\Http\Resources\Item;

use App\Http\Resources\TaxRate\TaxRateResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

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
                'type' => $item->getType(),
                'unit_name' => $item->getUnitName(),
                'category_name' => $item->getCategoryName(),
                'sale_price' => $item->getSalePrice(),
                'is_active' => $item->isActive(),
                'tax_rates' => TaxRateResource::collection(collect($item->getTaxRates())),
            ];
        })->toArray();
    }
}
