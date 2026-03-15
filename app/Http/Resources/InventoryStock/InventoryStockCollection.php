<?php

namespace App\Http\Resources\InventoryStock;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class InventoryStockCollection extends ResourceCollection
{
    public static $wrap = 'inventory_stocks';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($stock) {
            return [
                'id' => $stock->getId(),
                'store_name' => $stock->getStoreName(),
                'item_name' => $stock->getItemName(),
                'quantity_on_hand' => $stock->getQuantityOnHand(),
                'quantity_reserved' => $stock->getQuantityReserved(),
                'available_quantity' => $stock->getAvailableQuantity(),
            ];
        })->toArray();
    }
}
