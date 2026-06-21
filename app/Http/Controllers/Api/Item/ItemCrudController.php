<?php

namespace App\Http\Controllers\Api\Item;

use App\Application\Item\Services\ItemService;
use App\Domain\Entities\Item\DTOs\CreateItemData;
use App\Domain\Entities\Item\DTOs\UpdateItemData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Http\Resources\Item\ItemCollection;
use App\Http\Resources\Item\ItemCreateResource;
use App\Http\Resources\Item\ItemResource;
use App\Http\Resources\Item\UpdateItemResource;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemCrudController extends Controller
{
    public function __construct(private ItemService $service) {}

    public function index()
    {
        return new ItemCollection($this->service->index());
    }

    public function search(Request $request)
    {
        $query = $request->query('q', '');
        $type = $request->query('type');
        $partnerId = $request->query('partner_id');

        $queryBuilder = Item::forActiveCompany()
            ->with(['taxes.taxType', 'unit', 'physicalProfile'])
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('items.name', 'LIKE', "%{$query}%")
                        ->orWhere('items.sku', 'LIKE', "%{$query}%");
                });
            })
            ->when($type, function ($q) use ($type) {
                $q->where('items.type', $type);
            })
            ->where('items.is_active', true);

        if ($partnerId) {
            $queryBuilder->select('items.*', 'item_partner.id as association_id')
                ->leftJoin('item_partner', function ($join) use ($partnerId) {
                    $join->on('items.id', '=', 'item_partner.item_id')
                        ->where('item_partner.partner_id', '=', $partnerId);
                })
                ->orderByRaw('CASE WHEN item_partner.id IS NOT NULL THEN 0 ELSE 1 END')
                ->orderBy('items.name');
        } else {
            $queryBuilder->orderBy('name');
        }

        $items = $queryBuilder->limit(10)->get();

        return response()->json([
            'items' => $items->map(function ($item) use ($partnerId) {
                return [
                    'id' => $item->id,
                    'sku' => $item->sku,
                    'name' => $item->name,
                    'type' => $item->type,
                    'sale_price' => $item->sale_price,
                    'purchase_price' => $item->purchase_price,
                    'description' => $item->description ?? '',
                    'is_associated' => $partnerId ? (isset($item->association_id) && $item->association_id !== null) : false,
                    'unit' => $item->unit ? [
                        'id' => $item->unit->id,
                        'code' => $item->unit->code,
                        'name' => $item->unit->name,
                    ] : null,
                    'physical_profile' => $item->physicalProfile ? [
                        'barcode' => $item->physicalProfile->barcode,
                        'weight' => (float) $item->physicalProfile->weight,
                        'is_inventoriable' => (bool) $item->physicalProfile->is_inventoriable,
                        'has_batches' => (bool) $item->physicalProfile->has_batches,
                        'has_serials' => (bool) $item->physicalProfile->has_serials,
                        'stock_min' => (float) $item->physicalProfile->stock_min,
                        'has_stock_alert' => (bool) $item->physicalProfile->has_stock_alert,
                        'procurement_type' => $item->physicalProfile->procurement_type,
                    ] : null,
                    'tax_rates' => $item->taxes->map(function ($tax) {
                        return [
                            'id' => $tax->id,
                            'name' => $tax->name,
                            'rate' => (float) $tax->percentage,
                            'tax_type_id' => $tax->tax_type_id,
                            'tax_type_code' => $tax->taxType?->code,
                            'operation' => $tax->taxType?->operation?->value ?? 'add',
                        ];
                    }),
                ];
            }),
        ]);
    }

    public function store(StoreItemRequest $request)
    {
        $payload = $request->validated();
        if ($request->hasFile('image')) {
            $payload['image'] = $request->file('image')->store('items', 'public');
        }

        $data = CreateItemData::fromArray($payload);
        $item = $this->service->create($data);

        return (new ItemCreateResource($item))->response()->setStatusCode(201);
    }

    public function show(int $id)
    {
        $item = $this->service->show($id);
        if (! $item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        return new ItemResource($item);
    }

    public function update(UpdateItemRequest $request, int $id)
    {
        $payload = $request->validated();
        if ($request->hasFile('image')) {
            $payload['image'] = $request->file('image')->store('items', 'public');
        }

        $data = UpdateItemData::fromArray($payload);

        return new UpdateItemResource($this->service->update($id, $data));
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Item deleted successfully']);
    }
}
