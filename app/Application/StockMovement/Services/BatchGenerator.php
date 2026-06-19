<?php

namespace App\Application\StockMovement\Services;

use App\Models\Item;
use App\Models\Partner;
use Illuminate\Support\Str;

class BatchGenerator
{
    /**
     * Generate a unique internal batch number.
     */
    public static function generate(int $itemId, ?int $partnerId): string
    {
        $item = Item::findOrFail($itemId);
        $sku = Str::slug($item->sku);
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(4));

        if ($partnerId) {
            $partner = Partner::findOrFail($partnerId);
            $name = $partner->comercial_name ?: $partner->name;
            // Clean up name, take first 5 alphanumeric chars
            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 5));
            if (empty($prefix)) {
                $prefix = 'PROV'.$partnerId;
            }
        } else {
            $prefix = 'INT';
        }

        return "{$prefix}-{$sku}-{$date}-{$random}";
    }
}
