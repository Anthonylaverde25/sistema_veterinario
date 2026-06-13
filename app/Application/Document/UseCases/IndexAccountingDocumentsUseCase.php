<?php

declare(strict_types=1);

namespace App\Application\Document\UseCases;

use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

/**
 * Use Case: Get Accounting Documents
 *
 * Orchestrates queries and filters specific to accounting.
 */
class IndexAccountingDocumentsUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {}

    /**
     * Execute use case to get paginated accounting documents.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function __invoke(array $filters = []): array
    {
        return $this->repository->accounting($filters);
    }
}
