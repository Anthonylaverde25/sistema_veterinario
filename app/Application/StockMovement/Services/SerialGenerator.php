<?php

namespace App\Application\StockMovement\Services;

use App\Models\Item;
use App\Models\ItemSerial;

class SerialGenerator
{
    /**
     * Generate unique serial numbers for an item.
     * Format: [SKU]-[YYYYMM]-[SEQUENTIAL]
     */
    public static function generate(int $itemId, int $count = 1): array
    {
        $item = Item::findOrFail($itemId);

        // Clean SKU: alphanumeric only, uppercase
        $sku = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $item->sku));
        if (empty($sku)) {
            $sku = 'ITEM'.$item->id;
        }

        $date = now()->format('Ym');

        // Get current total serial count for this item to start correlation
        $currentCount = ItemSerial::where('item_id', $itemId)->count();

        $serials = [];
        for ($i = 1; $i <= $count; $i++) {
            $sequential = str_pad((string) ($currentCount + $i), 4, '0', STR_PAD_LEFT);
            $serials[] = "{$sku}-{$date}-{$sequential}";
        }

        return $serials;
    }
}
