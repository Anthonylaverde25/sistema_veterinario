<?php

namespace App\Http\Resources\InventoryStock;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CriticalStockCollection extends ResourceCollection
{
    public static $wrap = 'critical_stock';

    public function toArray(Request $request)
    {
        return $this->collection->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'stock_min' => (float) $item->stock_min,
                'current_stock' => (float) ($item->inventory_sum_quantity_on_hand ?? 0),
            ];
        })->toArray();
    }
}
