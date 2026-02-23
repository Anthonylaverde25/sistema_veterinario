<?php

namespace App\Application\Partner\UseCases;

use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\Partner;
use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;

class CreatePartnerUseCase
{
    public function __construct(
        private readonly PartnerRepositoryInterface $repository
    ) {
    }

    public function execute(CreatePartnerData $data): Partner
    {
        // Here we could add domain validation logic if needed
        // e.g., check if tax_id already exists (though likely handled by DB/Request validation)

        $entity = Partner::create($data);
        return $this->repository->create($entity);
    }
}
