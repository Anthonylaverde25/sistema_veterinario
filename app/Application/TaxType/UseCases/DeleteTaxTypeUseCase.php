<?php
declare(strict_types=1);

namespace App\Application\TaxType\UseCases;

use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterface;

final class DeleteTaxTypeUseCase
{
    public function __construct(
        private readonly TaxTypeRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
