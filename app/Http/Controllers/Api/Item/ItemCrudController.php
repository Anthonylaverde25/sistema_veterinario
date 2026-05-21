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

        $items = Item::forActiveCompany()
            ->with(['taxes.taxType', 'unit'])
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('sku', 'LIKE', "%{$query}%");
                });
            })
            ->when($type, function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->where('is_active', true)
            ->limit(10)
            ->get();

        return response()->json([
            'items' => $items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'sku' => $item->sku,
                    'name' => $item->name,
                    'type' => $item->type,
                    'sale_price' => $item->sale_price,
                    'purchase_price' => $item->purchase_price,
                    'description' => $item->description ?? '',
                    'unit' => $item->unit ? [
                        'id' => $item->unit->id,
                        'code' => $item->unit->code,
                        'name' => $item->unit->name,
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
