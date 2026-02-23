<?php

namespace App\Application\Partner\UseCases;

use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Domain\Entities\Partner\Partner;
use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;

class UpdatePartnerUseCase
{
    public function __construct(
        private readonly PartnerRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, UpdatePartnerData $data): Partner
    {
        $entity = $this->repository->show($id);

        if (!$entity) {
            throw new \Exception("Partner not found");
        }

        $updatedEntity = $entity->updateFrom($data);
        return $this->repository->update($updatedEntity);
    }
}
