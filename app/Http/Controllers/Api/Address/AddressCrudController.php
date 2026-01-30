<?php
namespace App\Http\Controllers\Api\Address;

use App\Application\Address\Services\AddressService;
use App\Domain\Entities\Addresses\DTOs\UpdateAddressData;
use App\Http\Requests\Addresses\UpdateAddressRequest;
use App\Http\Resources\Addresses\AddressResource;
use App\Http\Resources\Addresses\UpdateAddressResource;
use Illuminate\Http\JsonResponse;


class AddressCrudController
{
    public function __construct(
        private AddressService $addressService
    ) {
    }

    public function show(int $id): JsonResponse
    {
        $address = $this->addressService->show($id);
        return (new AddressResource($address))->response();
    }

    public function update(UpdateAddressRequest $request, int $id): JsonResponse
    {
        $data = UpdateAddressData::fromArray($request->validated());
        $address = $this->addressService->update($id, $data);
        return (new UpdateAddressResource($address))->response();
    }
}