<?php
declare(strict_types=1);

namespace App\Application\TaxType\UseCases;

use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterface;
use App\Domain\Entities\TaxType\DTOs\CreateTaxTypeData;
use App\Domain\Entities\TaxType\TaxType;

final class CreateTaxTypeUseCase
{
    public function __construct(
        private readonly TaxTypeRepositoryInterface $repository
    ) {
    }

    public function __invoke(CreateTaxTypeData $data): TaxType
    {
        $taxType = TaxType::create($data);
        return $this->repository->create($taxType);
    }
}
