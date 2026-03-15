<?php

namespace App\Http\Controllers\Api\UnitType;

use App\Application\UnitType\Services\UnitTypeService;
use App\Domain\Entities\UnitType\DTOs\CreateUnitTypeData;
use App\Domain\Entities\UnitType\DTOs\UpdateUnitTypeData;
use App\Http\Controllers\Controller;
use App\Http\Requests\UnitType\StoreUnitTypeRequest;
use App\Http\Requests\UnitType\UpdateUnitTypeRequest;
use App\Http\Resources\UnitType\UnitTypeCollection;
use App\Http\Resources\UnitType\UnitTypeResource;

class UnitTypeCrudController extends Controller
{
    public function __construct(
        private UnitTypeService $service
    ) {}

    public function index()
    {
        $unitTypes = $this->service->index();

        return new UnitTypeCollection($unitTypes);
    }

    public function store(StoreUnitTypeRequest $request)
    {
        $data = CreateUnitTypeData::fromArray($request->validated());
        $unitType = $this->service->create($data);

        return (new UnitTypeResource($unitType))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id)
    {
        $unitType = $this->service->show($id);
        if (! $unitType) {
            return response()->json(['message' => 'UnitType not found'], 404);
        }

        return new UnitTypeResource($unitType);
    }

    public function update(UpdateUnitTypeRequest $request, int $id)
    {
        $data = UpdateUnitTypeData::fromArray($request->validated());
        $unitType = $this->service->update($id, $data);

        return new UnitTypeResource($unitType);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'UnitType deleted successfully']);
    }
}
