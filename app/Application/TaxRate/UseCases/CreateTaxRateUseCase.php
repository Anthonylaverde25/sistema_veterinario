<?php
declare(strict_types=1);

namespace App\Application\TaxRate\UseCases;

use App\Domain\Interfaces\TaxRate\TaxRateRepositoryInterface;
use App\Domain\Entities\TaxRate\DTOs\CreateTaxRateData;
use App\Domain\Entities\TaxRate\TaxRate;

final class CreateTaxRateUseCase
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository
    ) {
    }

    public function __invoke(CreateTaxRateData $data): TaxRate
    {
        $taxRate = TaxRate::create($data);
        return $this->repository->create($taxRate);
    }
}
