<?php

namespace Database\Seeders;

use App\Models\InventoryStock;
use App\Models\Item;
use App\Models\Store;
use Illuminate\Database\Seeder;

class InventoryStockSeeder extends Seeder
{
    public function run(): void
    {
        $items = Item::where('type', 'physical')->get();
        $stores = Store::all();

        if ($items->isEmpty() || $stores->isEmpty()) {
            return;
        }

        foreach ($stores as $store) {
            foreach ($items as $item) {
                InventoryStock::firstOrCreate(
                    [
                        'store_id' => $store->id,
                        'item_id' => $item->id,
                    ],
                    [
                        'quantity_on_hand' => rand(10, 100),
                        'quantity_reserved' => rand(0, 5),
                        'last_count_at' => now(),
                    ]
                );
            }
        }
    }
}
