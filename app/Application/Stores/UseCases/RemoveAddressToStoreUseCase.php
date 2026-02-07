<?php
namespace App\Application\Stores\UseCases;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Interfaces\Addresses\AddressRepositoryInterface;
use App\Domain\Interfaces\Stores\StoreRepositoryInterface;
use Illuminate\Support\Facades\Log;

class RemoveAddressToStoreUseCase
{
    public function __construct(
        private StoreRepositoryInterface $repository,
        private AddressRepositoryInterface $addressRepository
    ) {
    }
    public function execute(int $store_id, int $address_id)
    {
        $store = $this->repository->show($store_id);

        $addressExists = collect($store->getAddresses())->contains(fn($address) => $address->getId() == $address_id);

        if (!$addressExists) {
            throw new \Exception('Address does not belong to this store');
        }
        $this->addressRepository->delete($address_id);
    }
}