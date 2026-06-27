<?php

namespace Database\Seeders;

use App\Application\StockMovement\UseCases\RegisterStockMovementUseCase;
use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Enums\StockMovementType;
use App\Models\Item;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    public function __construct(
        private RegisterStockMovementUseCase $registerStockMovementUseCase
    ) {}

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $items = Item::where('type', 'physical')->take(5)->get();
        $stores = Store::take(2)->get();

        if ($items->isEmpty() || $stores->count() < 2) {
            return;
        }

        $storeA = $stores[0];
        $storeB = $stores[1];

        foreach ($items as $item) {
            $hasSerials = \DB::table('item_physical_profiles')
                ->where('item_id', $item->id)
                ->value('has_serials') ?? false;

            // 1. Entrada de stock (Compra)
            $entrySerials = [];
            if ($hasSerials) {
                for ($i = 1; $i <= 100; $i++) {
                    $entrySerials[] = sprintf("%s-SM-%04d", $item->sku, $i);
                }
            }

            $this->registerStockMovementUseCase->execute(new RegisterStockMovementData(
                item_id: $item->id,
                source_store_id: null,
                destination_store_id: $storeA->id,
                quantity: 100,
                type: StockMovementType::ENTRY,
                reason: 'purchase',
                reference: 'FAC-001',
                user_id: $user->id,
                notes: 'Compra inicial de mercadería',
                serial_numbers: $entrySerials
            ));

            // 2. Transferencia a otro almacén
            $transferSerials = [];
            if ($hasSerials) {
                $transferSerials = \DB::table('item_serials')
                    ->where('item_id', $item->id)
                    ->where('store_id', $storeA->id)
                    ->where('status', 'available')
                    ->take(30)
                    ->pluck('serial_number')
                    ->toArray();
            }

            $this->registerStockMovementUseCase->execute(new RegisterStockMovementData(
                item_id: $item->id,
                source_store_id: $storeA->id,
                destination_store_id: $storeB->id,
                quantity: 30,
                type: StockMovementType::TRANSFER,
                reason: 'transfer',
                reference: 'TRF-001',
                user_id: $user->id,
                notes: 'Reabastecimiento de sucursal secundaria',
                serial_numbers: $transferSerials
            ));

            // 3. Salida de stock (Venta / Ajuste)
            $exitSerials = [];
            if ($hasSerials) {
                $exitSerials = \DB::table('item_serials')
                    ->where('item_id', $item->id)
                    ->where('store_id', $storeA->id)
                    ->where('status', 'available')
                    ->take(10)
                    ->pluck('serial_number')
                    ->toArray();
            }

            $this->registerStockMovementUseCase->execute(new RegisterStockMovementData(
                item_id: $item->id,
                source_store_id: $storeA->id,
                destination_store_id: null,
                quantity: 10,
                type: StockMovementType::EXIT,
                reason: 'sale',
                reference: 'VEN-001',
                user_id: $user->id,
                notes: 'Venta directa',
                serial_numbers: $exitSerials
            ));
        }
    }
}
