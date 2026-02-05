<?php
declare(strict_types=1);

namespace App\Application\DocumentTypes\UseCases;

use App\Domain\Interfaces\DocumentTypes\DocumentTypeRepositoryInterface;

final class IndexDocumentTypesUseCase
{
    public function __construct(
        private readonly DocumentTypeRepositoryInterface $repository
    ) {
    }

    public function __invoke(): array
    {
        return $this->repository->index();
    }
}
