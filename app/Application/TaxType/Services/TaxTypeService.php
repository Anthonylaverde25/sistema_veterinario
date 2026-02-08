<?php

namespace App\Application\TaxType\Services;

use App\Application\TaxType\UseCases\IndexTaxTypeUseCase;
use App\Application\TaxType\UseCases\ShowTaxTypeUseCase;
use App\Application\TaxType\UseCases\CreateTaxTypeUseCase;
use App\Application\TaxType\UseCases\UpdateTaxTypeUseCase;
use App\Application\TaxType\UseCases\DeleteTaxTypeUseCase;
use App\Application\TaxType\UseCases\ToggleTaxTypeStatusUseCase;
use App\Domain\Entities\TaxType\DTOs\CreateTaxTypeData;
use App\Domain\Entities\TaxType\DTOs\UpdateTaxTypeData;

class TaxTypeService
{
    public function __construct(
        public readonly IndexTaxTypeUseCase $indexTaxTypeUseCase,
        public readonly ShowTaxTypeUseCase $showTaxTypeUseCase,
        public readonly CreateTaxTypeUseCase $createTaxTypeUseCase,
        public readonly UpdateTaxTypeUseCase $updateTaxTypeUseCase,
        public readonly DeleteTaxTypeUseCase $deleteTaxTypeUseCase,
        public readonly ToggleTaxTypeStatusUseCase $toggleTaxTypeStatusUseCase
    ) {
    }

    public function index(): array
    {
        return ($this->indexTaxTypeUseCase)();
    }

    public function show(int $id)
    {
        return ($this->showTaxTypeUseCase)($id);
    }

    public function create(CreateTaxTypeData $data)
    {
        return ($this->createTaxTypeUseCase)($data);
    }

    public function update(int $id, UpdateTaxTypeData $data)
    {
        return ($this->updateTaxTypeUseCase)($id, $data);
    }

    public function delete(int $id): bool
    {
        return ($this->deleteTaxTypeUseCase)($id);
    }

    public function toggleStatus(int $id): bool
    {
        return ($this->toggleTaxTypeStatusUseCase)($id);
    }
}
