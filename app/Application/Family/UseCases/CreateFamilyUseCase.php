<?php

namespace App\Application\Family\UseCases;

use App\Domain\Entities\Family\DTOs\CreateFamilyData;
use App\Domain\Entities\Family\Family;
use App\Domain\Interfaces\Family\FamilyRepositoryInterface;

class CreateFamilyUseCase
{
    public function __construct(
        private FamilyRepositoryInterface $repository
    ) {
    }

    public function execute(CreateFamilyData $data): Family
    {
        $entity = Family::create($data);
        return $this->repository->create($entity);
    }
}
