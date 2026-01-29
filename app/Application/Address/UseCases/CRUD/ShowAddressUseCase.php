<?php
namespace App\Application\Address\UseCases\CRUD;

use App\Domain\Interfaces\Addresses\AddressRepositoryInterface;
use App\Domain\Entities\Addresses\Address;

class ShowAddressUseCase
{
    public function __construct(private AddressRepositoryInterface $addressRepository)
    {
    }

    public function execute(int $id): Address
    {
        return $this->addressRepository->show($id);
    }
}