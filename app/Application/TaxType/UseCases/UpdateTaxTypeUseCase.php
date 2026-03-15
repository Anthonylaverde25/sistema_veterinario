<?php

declare(strict_types=1);

namespace App\Application\TaxType\UseCases;

use App\Domain\Entities\TaxType\DTOs\UpdateTaxTypeData;
use App\Domain\Entities\TaxType\TaxType;
use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterface;

final class UpdateTaxTypeUseCase
{
    public function __construct(
        private readonly TaxTypeRepositoryInterface $repository
    ) {}

    public function __invoke(int $id, UpdateTaxTypeData $data): TaxType
    {
        $taxType = $this->repository->show($id);
        $updatedTaxType = $taxType->updateFrom($data);

        return $this->repository->update($updatedTaxType);
    }
}
