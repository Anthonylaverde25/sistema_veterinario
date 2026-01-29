<?php
namespace App\Http\Controllers\Api\Address;

use App\Application\Address\Services\AddressService;
use App\Http\Resources\Addresses\AddressResource;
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
}