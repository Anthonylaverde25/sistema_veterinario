<?php
declare(strict_types=1);

namespace App\Application\TaxRate\UseCases;

use App\Domain\Interfaces\TaxRate\TaxRateRepositoryInterface;
use App\Domain\Entities\TaxRate\DTOs\UpdateTaxRateData;
use App\Domain\Entities\TaxRate\TaxRate;

final class UpdateTaxRateUseCase
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id, UpdateTaxRateData $data): TaxRate
    {
        $taxRate = $this->repository->show($id);
        $updatedTaxRate = $taxRate->updateFrom($data);
        return $this->repository->update($updatedTaxRate);
    }
}
