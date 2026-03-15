<?php

namespace App\Application\Address\UseCases\CRUD;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Interfaces\Addresses\AddressRepositoryInterface;

class ShowAddressUseCase
{
    public function __construct(private AddressRepositoryInterface $addressRepository) {}

    public function execute(int $id): Address
    {
        return $this->addressRepository->show($id);
    }
}
