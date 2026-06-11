<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Address;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Interfaces\Addresses\AddressRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\Address\AddressMapper;
use App\Models\Address as EloquentAddress;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentAddressRepository implements AddressRepositoryInterface
{
    public function index(int $perPage = 15): LengthAwarePaginator
    {
        return EloquentAddress::ForActiveCompany()->paginate($perPage)
            ->through(fn ($address) => Address::fromPrimitives($address));
    }

    public function show(int $id): Address
    {
        $eloquentAddress = EloquentAddress::findOrFail($id);

        return AddressMapper::toDomain($eloquentAddress);
    }

    public function create(Address $address): Address
    {
        $eloquentAddress = EloquentAddress::create(AddressMapper::toEloquent($address));

        return $this->toEntity($eloquentAddress);
    }

    public function update(Address $address): Address
    {
        $eloquentAddress = EloquentAddress::findOrFail($address->getId());
        $eloquentAddress->update(AddressMapper::toEloquent($address));

        return AddressMapper::toDomain($eloquentAddress);
    }

    public function findByIdOrFail(int $id): Address
    {
        $model = EloquentAddress::findOrFail($id);

        return $this->toEntity($model);
    }

    public function paginate(int $perPage = 15): array
    {
        $paginator = EloquentAddress::ForActiveCompany()->paginate($perPage);

        return [
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    public function delete(int $id): bool
    {

        return EloquentAddress::destroy($id) > 0;
    }

    public function toModel(Address $address): EloquentAddress
    {
        $attributes = $this->addressToArray($address);

        if ($address->getId()) {
            $model = EloquentAddress::find($address->getId());
            $model?->fill($attributes);

            return $model ?? new EloquentAddress($attributes);
        }

        return new EloquentAddress($attributes);
    }

    public function toEntity(EloquentAddress $model): Address
    {
        return Address::fromPrimitives($model);
    }

    private function addressToArray(Address $address): array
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
            'latitude' => $address->getLatitude(),
            'longitude' => $address->getLongitude(),
        ];
    }
}
