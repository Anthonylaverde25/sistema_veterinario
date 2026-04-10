<?php

namespace App\Http\Resources\Pos;

use App\Domain\Entities\Item\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Item $resource
 */
class PosItemResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getId(),
            'sku' => $this->resource->getSku(),
            'name' => $this->resource->getName(),
            'image' => $this->resource->getImage(),
            'sale_price' => $this->resource->getSalePrice(),
            'category_id' => $this->resource->getCategoryId(),
            'category_name' => $this->resource->getCategoryName(),
            'unit_id' => $this->resource->getUnitId(),
            'unit_name' => $this->resource->getUnitName(),
            'total_stock' => $this->resource->getTotalStock(),
            'taxes' => array_map(function ($tax) {
                // Asumimos que $tax puede ser una entidad TaxRate o un array
                // Dependiendo de cómo se haya hidratado la entidad Item
                if (is_array($tax)) {
                    return [
                        'id' => $tax['id'],
                        'name' => $tax['name'],
                        'rate' => (float) $tax['rate'],
                    ];
                }
                
                // Si es un objeto (Entidad TaxRate)
                return [
                    'id' => method_exists($tax, 'getId') ? $tax->getId() : $tax->id,
                    'name' => method_exists($tax, 'getName') ? $tax->getName() : $tax->name,
                    'rate' => (float) (method_exists($tax, 'getPercentage') ? $tax->getPercentage() : ($tax->percentage ?? 0)),
                ];
            }, $this->resource->getTaxRates()),
        ];
    }
}
