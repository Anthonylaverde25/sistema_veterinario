<?php
declare(strict_types=1);

namespace App\Application\Address\Services;

use App\Application\Address\UseCases\CRUD\ShowAddressUseCase;
use App\Domain\Entities\Addresses\Address;

final class AddressService
{
    public function __construct(
        private readonly ShowAddressUseCase $showAddressUseCase
    ) {
    }

    public function show(int $id): Address
    {
        return $this->showAddressUseCase->execute($id);
    }
}
