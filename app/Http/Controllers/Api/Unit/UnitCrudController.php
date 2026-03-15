<?php

namespace App\Http\Controllers\Api\Unit;

use App\Application\Unit\Services\UnitService;
use App\Domain\Entities\Unit\DTOs\CreateUnitData;
use App\Domain\Entities\Unit\DTOs\UpdateUnitData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Unit\StoreUnitRequest;
use App\Http\Requests\Unit\UpdateUnitRequest;
use App\Http\Resources\Unit\UnitCollection;
use App\Http\Resources\Unit\UnitResource;

class UnitCrudController extends Controller
{
    public function __construct(private UnitService $service) {}

    public function index()
    {
        return new UnitCollection($this->service->index());
    }

    public function store(StoreUnitRequest $request)
    {
        $data = CreateUnitData::fromArray($request->validated());
        $unit = $this->service->create($data);

        return (new UnitResource($unit))->response()->setStatusCode(201);
    }

    public function show(int $id)
    {
        $unit = $this->service->show($id);
        if (! $unit) {
            return response()->json(['message' => 'Unit not found'], 404);
        }

        return new UnitResource($unit);
    }

    public function update(UpdateUnitRequest $request, int $id)
    {
        $data = UpdateUnitData::fromArray($request->validated());

        return new UnitResource($this->service->update($id, $data));
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Unit deleted successfully']);
    }
}
