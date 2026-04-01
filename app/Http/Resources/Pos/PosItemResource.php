<?php

namespace App\Http\Resources\Pos;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PosItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'name' => $this->name,
            'image' => $this->image,
            'sale_price' => (float) $this->sale_price,
            'category_id' => $this->category_id,
            'category_name' => $this->category?->name,
            'unit_id' => $this->unit_id,
            'unit_name' => $this->unit?->name,
            'total_stock' => (float) $this->total_stock,
            'taxes' => $this->taxes->map(function ($tax) {
                return [
                    'id' => $tax->id,
                    'name' => $tax->name,
                    'rate' => (float) $tax->rate,
                ];
            }),
        ];
    }
}
