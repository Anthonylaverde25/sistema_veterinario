<?php

namespace App\Application\Item\Validation;

use App\Domain\Entities\TaxRate\TaxRate;
use App\Domain\Interfaces\TaxRate\TaxRateRepositoryInterface;
use Illuminate\Validation\ValidationException;

class UniqueTaxTypePerItemValidator
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $taxRateRepository
    ) {
    }

    public function assert(array $taxRateIds): void
    {
        $duplicatedCodes = $this->getDuplicatedTaxTypeCodes($taxRateIds);

        if (!empty($duplicatedCodes)) {
            throw ValidationException::withMessages([
                'tax_rate_ids' => [$this->message($duplicatedCodes)],
            ]);
        }
    }

    public function getDuplicatedTaxTypeCodes(array $taxRateIds): array
    {
        if (empty($taxRateIds)) {
            return [];
        }

        /** @var TaxRate[] $taxRates */
        $taxRates = $this->taxRateRepository->findByIds($taxRateIds);

        return collect($taxRates)
            ->groupBy(fn(TaxRate $rate) => (string) $rate->getTaxTypeCode())
            ->filter(fn($group) => $group->count() > 1)
            ->keys()
            ->filter()
            ->values()
            ->all();
    }

    public function message(array $duplicatedCodes): string
    {
        return 'No se permite más de una tasa para el mismo tipo de impuesto: ' . implode(', ', $duplicatedCodes) . '.';
    }
}

