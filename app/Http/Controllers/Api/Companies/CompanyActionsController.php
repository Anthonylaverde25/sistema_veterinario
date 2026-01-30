<?php

namespace App\Http\Controllers\Api\Companies;

use App\Application\Companies\Services\CompanyService;
use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\Addresses\DTOs\CreateAddressData;
use App\Domain\Entities\Contacts\Contact;
use App\Domain\Entities\Contacts\DTOs\CreateContactData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Companies\AddCompanyAddressRequest;
use App\Http\Requests\Companies\AddCompanyContactRequest;
use App\Http\Resources\Addresses\AddressResource;
use App\Http\Resources\Contacts\ContactResource;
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

    public function addCompanyContact(AddCompanyContactRequest $request, int $id): JsonResponse
    {
        $dto = CreateContactData::fromArray($request->validated());
        $contactEntity = Contact::create($dto);

        $createdContact = $this->service->addCompanyContact($id, $contactEntity);

        return (new ContactResource($createdContact))
            ->response()
            ->setStatusCode(201);
    }
}
