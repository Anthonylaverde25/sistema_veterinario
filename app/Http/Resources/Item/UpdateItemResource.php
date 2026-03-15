<?php

namespace App\Http\Resources\Item;

use App\Domain\Entities\Item\Item;
use App\Http\Resources\TaxRate\TaxRateResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UpdateItemResource extends JsonResource
{
    public function __construct(Item $resource)
    {
        parent::__construct($resource);
    }

    public static $wrap = 'item';

    public function toArray(Request $request): array
    {
        $item = $this->resource;

        $data = [
            'id' => $item->getId(),
            'company_id' => $item->getCompanyId(),
            'sku' => $item->getSku(),
            'name' => $item->getName(),
            'image' => $item->getImage() ? asset(Storage::url($item->getImage())) : null,
            'type' => $item->getType(),
            'unit_id' => $item->getUnitId(),
            'unit_name' => $item->getUnitName(),
            'category_id' => $item->getCategoryId(),
            'category_name' => $item->getCategoryName(),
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
        ];

        if ($item->getType() === 'physical') {
            $data['physical_profile'] = $item->getPhysicalProfile();
        } else {
            $data['service_profile'] = $item->getServiceProfile();
        }

        return $data;
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Item updated successfully',
        ];
    }
}
