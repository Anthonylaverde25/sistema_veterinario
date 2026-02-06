<?php

namespace App\Application\Family\UseCases;

use App\Domain\Interfaces\Family\FamilyRepositoryInterface;
use App\Domain\Interfaces\Family\FamilyRepositoryInterfaceAction;
use App\Domain\Entities\Family\Family;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ToggleFamilyStatusUseCase
{
    public function __construct(
        private FamilyRepositoryInterfaceAction $repositoryAction,
        private FamilyRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        $family = $this->repository->show($id);

        if (!$family) {
            throw new ModelNotFoundException("Family not found with id {$id}");
        }

        $newStatus = !$family->isActive();

        return $this->repositoryAction->changeStatus($id, $newStatus);
    }
}
