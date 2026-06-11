<?php

namespace App\Http\Resources\Addresses;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UpdateAddressResource extends JsonResource
{
    public static $wrap = 'address';

    public function toArray(Request $request): array
    {
        $address = $this->resource;

        return [
            'id' => $address->getId(),
            'street' => $address->getStreet(),
            'street_2' => $address->getStreet2(),
            'city' => $address->getCity(),
            'state' => $address->getState(),
            'postal_code' => $address->getPostalCode(),
            'country' => $address->getCountry(),
            'county' => $address->getCounty(),
            'default' => $address->getDefault(),
            'latitude' => $address->getLatitude(),
            'longitude' => $address->getLongitude(),
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Dirección actualizada exitosamente',
        ];
    }
}
