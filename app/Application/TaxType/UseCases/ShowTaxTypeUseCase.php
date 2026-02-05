<?php
declare(strict_types=1);

namespace App\Application\TaxType\UseCases;

use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterface;
use App\Domain\Entities\TaxType\TaxType;

final class ShowTaxTypeUseCase
{
    public function __construct(
        private readonly TaxTypeRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): TaxType
    {
        return $this->repository->show($id);
    }
}
