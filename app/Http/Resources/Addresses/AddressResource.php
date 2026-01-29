<?php

namespace App\Http\Resources\Addresses;

// use App\Domain\Entities\Addresses\Address;
use App\Models\Address as EloquentAddress;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    public function __construct($resource)
    {
        parent::__construct($resource);
    }

    public static $wrap = 'address';

    public function toArray(Request $request): array
    {
        $address = $this->resource;

        // // Handle Eloquent model
        // if ($address instanceof EloquentAddress) {
        //     return [
        //         'id' => $address->id,
        //         'street' => $address->street,
        //         'street_2' => $address->street_2,
        //         'city' => $address->city,
        //         'state' => $address->state,
        //         'postal_code' => $address->postal_code,
        //         'country' => $address->country,
        //         'default' => $address->default,
        //     ];
        // }

        // Handle Domain Entity
        return [
            'id' => $address->getId(),
            'street' => $address->getStreet(),
            'street_2' => $address->getStreet2(),
            'city' => $address->getCity(),
            'state' => $address->getState(),
            'postal_code' => $address->getPostalCode(),
            'country' => $address->getCountry(),
            'default' => $address->getDefault(),
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Direccion creada exitosamente',
        ];
    }
}
