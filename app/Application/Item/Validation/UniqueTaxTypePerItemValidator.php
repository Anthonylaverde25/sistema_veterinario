<?php

namespace App\Application\Item\Validation;

use App\Models\TaxRate;
use Illuminate\Validation\ValidationException;

class UniqueTaxTypePerItemValidator
{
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

        $taxRates = TaxRate::query()
            ->forActiveCompany()
            ->whereIn('id', array_values(array_unique($taxRateIds)))
            ->with('taxType:id,code,name')
            ->get();

        return $taxRates
            ->groupBy(fn(TaxRate $rate) => (string) optional($rate->taxType)->code)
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

