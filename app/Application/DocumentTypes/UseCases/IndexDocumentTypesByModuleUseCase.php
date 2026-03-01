<?php
declare(strict_types=1);

namespace App\Application\DocumentTypes\UseCases;

use App\Domain\Interfaces\DocumentTypes\DocumentTypeRepositoryActionInterface;

final class IndexDocumentTypesByModuleUseCase
{
    public function __construct(
        private readonly DocumentTypeRepositoryActionInterface $repository
    ) {
    }

    public function __invoke(string $module): array
    {
        return $this->repository->indexByModule($module);
    }
}
