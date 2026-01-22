<?php

namespace App\Http\Controllers\Api\Companies;

use App\Application\Companies\UseCases\service\CompanyService;
use App\Domain\Entities\Companies\DTOs\CreateCompanyData;
use App\Domain\Entities\Companies\DTOs\UpdateCompanyData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Companies\StoreCompanyRequest;
use App\Http\Requests\Companies\UpdateCompanyRequest;
use App\Http\Resources\Companies\CompanyResource;
use App\Http\Resources\Companies\CompanyCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyCrudController extends Controller
{
    public function __construct(
        private readonly CompanyService $service
    ) {
    }

    public function index(Request $request): CompanyCollection
    {
        $perPage = (int) $request->get('per_page', 15);
        $companies = $this->service->index($perPage);

        return new CompanyCollection($companies);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $data = CreateCompanyData::fromArray($request->validated());
        $company = $this->service->create($data);

        return (new CompanyResource($company))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): CompanyResource
    {
        $company = $this->service->show($id);

        return new CompanyResource($company);
    }

    public function update(UpdateCompanyRequest $request, int $id): CompanyResource
    {
        $data = UpdateCompanyData::fromArray($request->validated());
        $company = $this->service->update($id, $data);

        return new CompanyResource($company);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Company deleted successfully'
        ], 200);
    }
}
