<?php

namespace App\Http\Controllers\API\TaxRate;

use App\Http\Controllers\Controller;
use App\Application\TaxRate\Services\TaxRateService;
use App\Http\Resources\TaxRate\TaxRateCollection;
use App\Http\Resources\TaxRate\TaxRateResource;
use App\Http\Resources\TaxRate\TaxRateCreatedResource;
use App\Http\Resources\TaxRate\TaxRateUpdatedResource;
use App\Http\Requests\TaxRate\StoreTaxRateRequest;
use App\Http\Requests\TaxRate\UpdateTaxRateRequest;
use App\Domain\Entities\TaxRate\DTOs\CreateTaxRateData;
use App\Domain\Entities\TaxRate\DTOs\UpdateTaxRateData;

class TaxRateCrudController extends Controller
{
    public function __construct(
        private readonly TaxRateService $taxRateService
    ) {
    }

    public function index()
    {
        $taxRates = $this->taxRateService->index();
        return new TaxRateCollection($taxRates);
    }

    public function show(int $id)
    {
        $taxRate = $this->taxRateService->show($id);
        return new TaxRateResource($taxRate);
    }

    public function store(StoreTaxRateRequest $request)
    {
        $data = CreateTaxRateData::fromArray($request->validated());
        $taxRate = $this->taxRateService->create($data);
        return (new TaxRateCreatedResource($taxRate))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateTaxRateRequest $request, int $id)
    {
        $data = UpdateTaxRateData::fromArray($request->validated());
        $taxRate = $this->taxRateService->update($id, $data);
        return new TaxRateUpdatedResource($taxRate);
    }
}
