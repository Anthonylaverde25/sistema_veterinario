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

class ItemCrudController extends Controller
{
    public function __construct(private ItemService $service)
    {
    }

    public function index()
    {
        return new ItemCollection($this->service->index());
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
        if (!$item)
            return response()->json(['message' => 'Item not found'], 404);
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
