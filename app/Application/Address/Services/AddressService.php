<?php

declare(strict_types=1);

namespace App\Application\Address\Services;

use App\Application\Address\UseCases\CRUD\ShowAddressUseCase;
use App\Application\Address\UseCases\CRUD\UpdateAddressUseCase;
use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\Addresses\DTOs\UpdateAddressData;

final class AddressService
{
    public function __construct(
        private readonly ShowAddressUseCase $showAddressUseCase,
        private readonly UpdateAddressUseCase $updateAddressUseCase
    ) {}

    public function show(int $id): Address
    {
        return $this->showAddressUseCase->execute($id);
    }

    public function update(int $id, UpdateAddressData $data): Address
    {
        return $this->updateAddressUseCase->execute($id, $data);
    }
}
