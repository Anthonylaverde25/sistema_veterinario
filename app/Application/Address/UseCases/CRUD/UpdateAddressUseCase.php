<?php
declare(strict_types=1);

namespace App\Application\Address\UseCases\CRUD;

use App\Domain\Interfaces\Addresses\AddressRepositoryInterface;
use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\Addresses\DTOs\UpdateAddressData;

class UpdateAddressUseCase
{
    public function __construct(private readonly AddressRepositoryInterface $addressRepository)
    {
    }

    public function execute(int $id, UpdateAddressData $data): Address
    {
        $address = $this->addressRepository->findByIdOrFail($id);
        $updatedAddress = $address->updateFrom($data);
        return $this->addressRepository->update($updatedAddress);
    }
}
