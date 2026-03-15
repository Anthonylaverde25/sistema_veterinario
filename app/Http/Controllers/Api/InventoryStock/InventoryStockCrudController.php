<?php

namespace App\Http\Controllers\Api\InventoryStock;

use App\Application\InventoryStock\Services\InventoryStockService;
use App\Domain\Entities\InventoryStock\DTOs\CreateInventoryStockData;
use App\Domain\Entities\InventoryStock\DTOs\UpdateInventoryStockData;
use App\Http\Controllers\Controller;
use App\Http\Requests\InventoryStock\StoreInventoryStockRequest;
use App\Http\Requests\InventoryStock\UpdateInventoryStockRequest;
use App\Http\Resources\InventoryStock\InventoryStockCollection;
use App\Http\Resources\InventoryStock\InventoryStockResource;

class InventoryStockCrudController extends Controller
{
    public function __construct(private InventoryStockService $service) {}

    public function index()
    {
        return new InventoryStockCollection($this->service->index());
    }

    public function store(StoreInventoryStockRequest $request)
    {
        $data = CreateInventoryStockData::fromArray($request->validated());
        $stock = $this->service->create($data);

        return (new InventoryStockResource($stock))->response()->setStatusCode(201);
    }

    public function show(int $id)
    {
        $stock = $this->service->show($id);
        if (! $stock) {
            return response()->json(['message' => 'Inventory stock not found'], 404);
        }

        return new InventoryStockResource($stock);
    }

    public function update(UpdateInventoryStockRequest $request, int $id)
    {
        $data = UpdateInventoryStockData::fromArray($request->validated());

        return new InventoryStockResource($this->service->update($id, $data));
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Inventory stock deleted successfully']);
    }
}
