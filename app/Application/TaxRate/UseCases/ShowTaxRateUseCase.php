<?php
declare(strict_types=1);

namespace App\Application\TaxRate\UseCases;

use App\Domain\Interfaces\TaxRate\TaxRateRepositoryInterface;
use App\Domain\Entities\TaxRate\TaxRate;

final class ShowTaxRateUseCase
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): TaxRate
    {
        return $this->repository->show($id);
    }
}
