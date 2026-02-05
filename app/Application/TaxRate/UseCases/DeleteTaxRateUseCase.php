<?php
declare(strict_types=1);

namespace App\Application\TaxRate\UseCases;

use App\Domain\Interfaces\TaxRate\TaxRateRepositoryInterface;

final class DeleteTaxRateUseCase
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
