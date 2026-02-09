<?php

namespace App\Application\Partner\UseCases;

use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;
use Illuminate\Support\Collection;

class GetPartnersUseCase
{
    public function __construct(
        private readonly PartnerRepositoryInterface $repository
    ) {
    }

    public function execute(): Collection
    {
        return $this->repository->index();
    }
}
