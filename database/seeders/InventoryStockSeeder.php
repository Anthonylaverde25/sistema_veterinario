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
                $hasSerials = \DB::table('item_physical_profiles')
                    ->where('item_id', $item->id)
                    ->value('has_serials') ?? false;

                $quantityOnHand = rand(10, 100);
                $quantityReserved = rand(0, 5);

                $stock = InventoryStock::firstOrCreate(
                    [
                        'store_id' => $store->id,
                        'item_id' => $item->id,
                    ],
                    [
                        'quantity_on_hand' => $quantityOnHand,
                        'quantity_reserved' => $quantityReserved,
                        'last_count_at' => now(),
                    ]
                );

                if ($hasSerials) {
                    for ($i = 1; $i <= $quantityOnHand; $i++) {
                        $serialNum = sprintf("%s-ST%d-%04d", $item->sku, $store->id, $i);
                        \DB::table('item_serials')->insertOrIgnore([
                            'item_id' => $item->id,
                            'store_id' => $store->id,
                            'serial_number' => $serialNum,
                            'status' => 'available',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }
}
