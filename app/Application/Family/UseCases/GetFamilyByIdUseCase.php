<?php

namespace App\Application\Family\UseCases;

use App\Domain\Entities\Family\Family;
use App\Domain\Interfaces\Family\FamilyRepositoryInterface;

class GetFamilyByIdUseCase
{
    public function __construct(
        private FamilyRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): ?Family
    {
        return $this->repository->show($id);
    }
}
