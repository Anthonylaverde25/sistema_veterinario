<?php

namespace App\Http\Controllers\Api\Item;

use App\Application\Item\Services\ItemService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\UpdateStockAlertRequest;
use App\Http\Resources\Item\ItemResource;
use App\Models\ItemPhysicalProfile;

class ItemActionsController extends Controller
{
    public function __construct(private ItemService $service)
    {
    }

    public function updateStockAlert(UpdateStockAlertRequest $request, int $id)
    {
        $profile = ItemPhysicalProfile::where('item_id', $id)->first();

        if (!$profile) {
            return response()->json(['message' => 'Este artículo no tiene perfil físico'], 404);
        }

        $profile->update([
            'has_stock_alert' => $request->validated('has_stock_alert'),
            'stock_min' => $request->validated('stock_min'),
        ]);

        $item = $this->service->show($id);

        return new ItemResource($item);
    }
}
