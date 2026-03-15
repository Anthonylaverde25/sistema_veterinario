<?php

namespace App\Domain\Interfaces\Addresses;

use App\Domain\Entities\Addresses\Address;
use App\Models\Address as AddressModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface AddressRepositoryInterface
{
    public function index(int $perPage = 15): LengthAwarePaginator;

    public function show(int $id): Address;

    public function create(Address $address): Address;

    public function findByIdOrFail(int $id): Address;

    public function paginate(int $perPage = 15): array;

    public function update(Address $address): Address;

    public function delete(int $id): bool;

    public function toModel(Address $address): AddressModel;

    public function toEntity(AddressModel $model): Address;
}
