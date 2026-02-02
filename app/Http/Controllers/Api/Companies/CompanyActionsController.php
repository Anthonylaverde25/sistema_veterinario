<?php

namespace App\Http\Controllers\Api\Companies;
use Illuminate\Http\Request;
use App\Application\Companies\Services\CompanyService;
use App\Domain\Entities\Addresses\DTOs\CreateAddressData;
use App\Domain\Entities\Contacts\DTOs\CreateContactData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Companies\AddCompanyAddressRequest;
use App\Http\Requests\Companies\AddCompanyContactRequest;
use App\Http\Resources\Addresses\AddressResource;
use App\Http\Resources\Contacts\ContactResource;
use App\Http\Resources\Companies\SetDefaultAddressResource;
use App\Http\Resources\Companies\SetDefaultContactResource;
use App\Http\Resources\BankAccounts\BankAccountResource;
use App\Domain\Entities\BankAccounts\DTOs\CreateBankAccountData;
use App\Http\Requests\Companies\AddCompanyBankAccountRequest;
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
        $createdAddress = $this->service->addCompanyAddress($id, $dto);

        return (new AddressResource($createdAddress))
            ->response()
            ->setStatusCode(201);
    }

    public function addCompanyContact(AddCompanyContactRequest $request, int $id): JsonResponse
    {
        $dto = CreateContactData::fromArray($request->validated());
        $createdContact = $this->service->addCompanyContact($id, $dto);

        return (new ContactResource($createdContact))
            ->response()
            ->setStatusCode(201);
    }


    public function changeDefaultAddress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'address_id' => 'required|integer|exists:addresses,id'
        ]);

        $this->service->changeDefaultAddress($validated['address_id']);

        return (new SetDefaultAddressResource(null))
            ->response()
            ->setStatusCode(200);
    }

    public function changeDefaultContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'contact_id' => 'required|integer|exists:contacts,id'
        ]);

        $this->service->changeDefaultContact($validated['contact_id']);

        return (new SetDefaultContactResource(null))
            ->response()
            ->setStatusCode(200);
    }

    public function addCompanyBankAccount(AddCompanyBankAccountRequest $request): JsonResponse
    {
        $dto = CreateBankAccountData::fromArray($request->validated());
        $createdBankAccount = $this->service->addCompanyBankAccount($dto);

        return (new BankAccountResource($createdBankAccount))
            ->response()
            ->setStatusCode(201);
    }
}
