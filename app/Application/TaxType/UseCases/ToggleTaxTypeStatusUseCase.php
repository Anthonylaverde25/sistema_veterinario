<?php

namespace App\Application\TaxType\UseCases;

use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterface;
use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterfaceAction;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ToggleTaxTypeStatusUseCase
{
    public function __construct(
        private TaxTypeRepositoryInterfaceAction $repositoryAction,
        private TaxTypeRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): bool
    {
        $taxType = $this->repository->show($id);

        if (!$taxType) {
            throw new ModelNotFoundException("Tax Type not found with id {$id}");
        }

        $newStatus = !$taxType->getIsActive();

        return $this->repositoryAction->changeStatus($id, $newStatus);
    }
}
