<?php

namespace App\Application\Partner\UseCases;

use App\Domain\Entities\Partner\Partner;
use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;

class GetPartnerByIdUseCase
{
    public function __construct(
        private readonly PartnerRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): ?Partner
    {
        return $this->repository->show($id);
    }
}
