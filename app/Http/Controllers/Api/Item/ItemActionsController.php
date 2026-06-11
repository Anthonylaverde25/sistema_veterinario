<?php

namespace App\Http\Controllers\Api\Item;

use App\Application\Item\Services\ItemService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\UpdateStockAlertRequest;
use App\Http\Resources\InventoryStock\CriticalStockCollection;
use App\Http\Resources\Item\ItemResource;
use App\Models\Item;
use App\Models\ItemPhysicalProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemActionsController extends Controller
{
    public function __construct(
        private ItemService $service
    ) {}

    public function updateStockAlert(UpdateStockAlertRequest $request, int $id)
    {
        $profile = ItemPhysicalProfile::where('item_id', $id)->first();

        if (! $profile) {
            return response()->json([
                'message' => 'Este artículo no tiene perfil físico',
            ], 404);
        }

        $profile->update([
            'has_stock_alert' => $request->validated('has_stock_alert'),
            'stock_min' => $request->validated('stock_min'),
        ]);

        $item = $this->service->show($id);

        return new ItemResource($item);
    }

    public function stockAvailability(Request $request, int $id)
    {
        $storeId = $request->query('store_id');
        $quantity = (float) $request->query('quantity', 0.0);

        if (! $storeId) {
            return response()->json([
                'message' => 'El store_id es requerido',
            ], 422);
        }

        // Obtener stock disponible en la sucursal destino
        $stock = DB::table('inventory_stock')
            ->where('item_id', $id)
            ->where('store_id', $storeId)
            ->first();

        $targetStoreName = DB::table('stores')
            ->where('id', $storeId)
            ->value('name') ?? 'Por Defecto';

        $available = $stock
            ? ((float) $stock->quantity_on_hand - (float) $stock->quantity_reserved)
            : 0.0;

        $isInsufficient = $available < $quantity;

        $deficit = $isInsufficient
            ? ($quantity - $available)
            : 0.0;

        $alternatives = [];

        if ($isInsufficient) {
            $companyId = $request->user()->active_company_id;

            $alternatives = DB::table('inventory_stock')
                ->join('stores', 'inventory_stock.store_id', '=', 'stores.id')
                ->where('inventory_stock.item_id', $id)
                ->where('stores.company_id', $companyId)
                ->where('stores.is_active', true)
                ->where('stores.id', '!=', $storeId)
                ->select(
                    'stores.id as store_id',
                    'stores.name as name',
                    DB::raw(
                        'inventory_stock.quantity_on_hand - inventory_stock.quantity_reserved as available_stock'
                    )
                )
                ->get()
                ->map(fn ($row) => [
                    'store_id' => $row->store_id,
                    'name' => $row->name,
                    'available_stock' => (float) $row->available_stock,
                ])
                ->toArray();
        }

        return response()->json([
            'item_id' => $id,
            'store_id' => (int) $storeId,
            'store_name' => $targetStoreName,
            'available_stock' => $available,
            'is_insufficient' => $isInsufficient,
            'deficit' => $deficit,
            'alternative_stores' => $alternatives,
        ]);
    }

    //  public function lowStock(int $threshold = 5)
    // {
    //     return Item::query()
    //         // 1. Filtramos usando EXISTS (no trae la relación a memoria, solo verifica)
    //         ->whereHas('physicalProfile', fn($q) => $q->where('is_inventoriable', true))
    //         // 2. Calcula la suma mediante una subconsulta (crea la propiedad inventory_sum_quantity_on_hand)
    //         ->withSum('inventory', 'quantity_on_hand')
    //         // 3. Agrupamos/Filtramos por el resultado de la suma para obtener el stock crítico
    //         ->having('inventory_sum_quantity_on_hand', '<=', $threshold)
    //         ->get();
    // }

    public function lowStock()
    {
        $query = Item::query()
            ->select(
                'items.id',
                'items.name',
                'item_physical_profiles.stock_min'
            )
            ->join(
                'item_physical_profiles',
                'item_physical_profiles.item_id',
                '=',
                'items.id'
            )
            ->withSum('inventory', 'quantity_on_hand')
            ->where('item_physical_profiles.is_inventoriable', true)
            ->where('item_physical_profiles.has_stock_alert', true)
            ->havingRaw(
                'COALESCE(inventory_sum_quantity_on_hand, 0) < item_physical_profiles.stock_min'
            )
            ->get();

        return new CriticalStockCollection($query);
    }
}
