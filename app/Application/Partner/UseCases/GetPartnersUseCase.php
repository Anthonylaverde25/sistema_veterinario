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

    public function execute(?string $type = null, ?string $search = null): Collection
    {
        return $this->repository->index($type, $search);
    }
}
