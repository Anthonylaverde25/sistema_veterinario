<?php

namespace App\Application\Family\UseCases;

use App\Domain\Entities\Family\DTOs\UpdateFamilyData;
use App\Domain\Entities\Family\Family;
use App\Domain\Interfaces\Family\FamilyRepositoryInterface;

class UpdateFamilyUseCase
{
    public function __construct(
        private FamilyRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, UpdateFamilyData $data): Family
    {
        return $this->repository->update($id, $data);
    }
}
