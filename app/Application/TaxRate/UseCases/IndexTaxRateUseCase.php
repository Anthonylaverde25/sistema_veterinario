<?php
declare(strict_types=1);

namespace App\Application\TaxRate\UseCases;

use App\Domain\Interfaces\TaxRate\TaxRateRepositoryInterface;

final class IndexTaxRateUseCase
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository
    ) {
    }

    public function __invoke(): array
    {
        return $this->repository->index();
    }
}
