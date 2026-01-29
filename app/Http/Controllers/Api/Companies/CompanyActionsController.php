<?php

namespace App\Http\Controllers\Api\Companies;

use App\Application\Companies\Services\CompanyService;
use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\Addresses\DTOs\CreateAddressData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Companies\AddCompanyAddressRequest;
use App\Http\Resources\Addresses\AddressResource;
use Illuminate\Http\JsonResponse;

class CompanyActionsController extends Controller
{
    public function __construct(
        private readonly CompanyService $service
    ) {
    }

    public function addCompanyAddress(AddCompanyAddressRequest $request, int $id): JsonResponse
    {
        $dto = CreateAddressData::fromArray($request->validated());
        $addressEntity = Address::create($dto);

        $createdAddress = $this->service->addCompanyAddress($id, $addressEntity);

        return (new AddressResource($createdAddress))
            ->response()
            ->setStatusCode(201);
    }
}
