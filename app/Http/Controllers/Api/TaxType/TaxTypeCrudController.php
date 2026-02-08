<?php

namespace App\Http\Controllers\Api\TaxType;

use App\Http\Controllers\Controller;
use App\Application\TaxType\Services\TaxTypeService;
use App\Http\Resources\TaxType\TaxTypeCollection;
use App\Http\Resources\TaxType\TaxTypeResource;
use App\Http\Resources\TaxType\TaxTypeCreatedResource;
use App\Http\Resources\TaxType\TaxTypeUpdatedResource;
use App\Http\Requests\TaxType\StoreTaxTypeRequest;
use App\Http\Requests\TaxType\UpdateTaxTypeRequest;
use App\Domain\Entities\TaxType\DTOs\CreateTaxTypeData;
use App\Domain\Entities\TaxType\DTOs\UpdateTaxTypeData;

class TaxTypeCrudController extends Controller
{
    public function __construct(
        private readonly TaxTypeService $taxTypeService
    ) {
    }

    public function index()
    {
        $taxTypes = $this->taxTypeService->index();
        return new TaxTypeCollection($taxTypes);
    }

    public function show(int $id)
    {
        $taxType = $this->taxTypeService->show($id);
        return new TaxTypeResource($taxType);
    }

    public function store(StoreTaxTypeRequest $request)
    {
        $data = CreateTaxTypeData::fromArray($request->validated());
        $taxType = $this->taxTypeService->create($data);
        return (new TaxTypeCreatedResource($taxType))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateTaxTypeRequest $request, int $id)
    {
        $data = UpdateTaxTypeData::fromArray($request->validated());
        $taxType = $this->taxTypeService->update($id, $data);
        return new TaxTypeUpdatedResource($taxType);
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        $this->taxTypeService->delete($id);
        return response()->json(['message' => 'Tax type deleted successfully'], 200);
    }
}
