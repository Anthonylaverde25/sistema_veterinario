<?php

namespace App\Application\Partner\UseCases;

use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;
use Illuminate\Support\Collection;

class GetSupplierPartnersUseCase
{
    public function __construct(
        private readonly PartnerRepositoryInterface $repository
    ) {
    }

    public function execute(): Collection
    {
        return $this->repository->suppliers();
    }
}

