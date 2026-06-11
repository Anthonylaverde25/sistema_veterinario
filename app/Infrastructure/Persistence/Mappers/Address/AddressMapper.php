<?php

namespace App\Infrastructure\Persistence\Mappers\Address;

use App\Domain\Entities\Addresses\Address;
use App\Models\Address as EloquentAddress;

class AddressMapper
{
    public static function toDomain(EloquentAddress $eloquentAddress): Address
    {
        return Address::fromPrimitives($eloquentAddress);
    }

    public static function toEloquent(Address $address): array
    {
        return [
            'street' => $address->getStreet(),
            'street_2' => $address->getStreet2(),
            'city' => $address->getCity(),
            'state' => $address->getState(),
            'postal_code' => $address->getPostalCode(),
            'country' => $address->getCountry(),
            'county' => $address->getCounty(),
            'addressable_id' => $address->getAddressableId(),
            'addressable_type' => $address->getAddressableType(),
            'default' => $address->getDefault(),
            'latitude' => $address->getLatitude(),
            'longitude' => $address->getLongitude(),
        ];
    }
}
