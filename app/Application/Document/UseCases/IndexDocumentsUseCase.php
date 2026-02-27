<?php

namespace App\Application\Document\UseCases;

use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

class IndexDocumentsUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {
    }

    public function __invoke(array $filters = []): array
    {
        return $this->repository->index($filters);
    }
}
