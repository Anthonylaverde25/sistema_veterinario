<?php

namespace App\Http\Resources\InventoryStock;

use App\Domain\Entities\InventoryStock\InventoryStock;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryStockResource extends JsonResource
{
    public static $wrap = 'inventory_stock';

    public function toArray(Request $request): array
    {
        /** @var InventoryStock $stock */
        $stock = $this->resource;

        return [
            'id' => $stock->getId(),
            'store_id' => $stock->getStoreId(),
            'store_name' => $stock->getStoreName(),
            'item_id' => $stock->getItemId(),
            'item_name' => $stock->getItemName(),
            'quantity_on_hand' => $stock->getQuantityOnHand(),
            'quantity_reserved' => $stock->getQuantityReserved(),
            'available_quantity' => $stock->getAvailableQuantity(),
            'last_count_at' => $stock->getLastCountAt(),
        ];
    }
}
