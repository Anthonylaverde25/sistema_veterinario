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
            $data = [
                'id' => $item->getId(),
                'sku' => $item->getSku(),
                'name' => $item->getName(),
                'image' => $item->getImage() ? asset(Storage::url($item->getImage())) : null,
                'type' => $item->getType(),
                'unit_name' => $item->getUnitName(),
                'partner_id' => $item->getPartnerId(),
                'partner_name' => $item->getPartnerName(),
                'partners' => array_map(fn ($p) => [
                    'id' => $p['id'],
                    'name' => $p['name'],
                    'is_default' => $p['is_default'],
                ], $item->getPartners()),
                'category' => $item->getCategory() ? new \App\Http\Resources\Category\CategoryResource($item->getCategory()) : null,
                'sale_price' => $item->getSalePrice(),
                'total_stock' => $item->getTotalStock(),
                'stock_min' => $item->getType() === 'physical' && $item->getPhysicalProfile() ? (float) ($item->getPhysicalProfile()['stock_min'] ?? 0) : null,
                'is_active' => $item->isActive(),
                'tax_rates' => TaxRateResource::collection(collect($item->getTaxRates())),
                'inventory' => \App\Http\Resources\InventoryStock\InventoryStockResource::collection(collect($item->getInventory())),
            ];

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
        })->toArray();
    }
}
