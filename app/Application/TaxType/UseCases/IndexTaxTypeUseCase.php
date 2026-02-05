<?php
declare(strict_types=1);

namespace App\Application\TaxType\UseCases;

use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterface;

final class IndexTaxTypeUseCase
{
    public function __construct(
        private readonly TaxTypeRepositoryInterface $repository
    ) {
    }

    public function __invoke(): array
    {
        return $this->repository->index();
    }
}
