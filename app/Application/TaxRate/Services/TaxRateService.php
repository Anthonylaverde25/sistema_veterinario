<?php

namespace App\Application\TaxRate\Services;

use App\Application\TaxRate\UseCases\IndexTaxRateUseCase;
use App\Application\TaxRate\UseCases\ShowTaxRateUseCase;
use App\Application\TaxRate\UseCases\CreateTaxRateUseCase;
use App\Application\TaxRate\UseCases\UpdateTaxRateUseCase;
use App\Application\TaxRate\UseCases\DeleteTaxRateUseCase;
use App\Domain\Entities\TaxRate\DTOs\CreateTaxRateData;
use App\Domain\Entities\TaxRate\DTOs\UpdateTaxRateData;

class TaxRateService
{
    public function __construct(
        public readonly IndexTaxRateUseCase $indexTaxRateUseCase,
        public readonly ShowTaxRateUseCase $showTaxRateUseCase,
        public readonly CreateTaxRateUseCase $createTaxRateUseCase,
        public readonly UpdateTaxRateUseCase $updateTaxRateUseCase,
        public readonly DeleteTaxRateUseCase $deleteTaxRateUseCase
    ) {
    }

    public function index(): array
    {
        return ($this->indexTaxRateUseCase)();
    }

    public function show(int $id)
    {
        return ($this->showTaxRateUseCase)($id);
    }

    public function create(CreateTaxRateData $data)
    {
        return ($this->createTaxRateUseCase)($data);
    }

    public function update(int $id, UpdateTaxRateData $data)
    {
        return ($this->updateTaxRateUseCase)($id, $data);
    }

    public function delete(int $id): bool
    {
        return ($this->deleteTaxRateUseCase)($id);
    }
}
