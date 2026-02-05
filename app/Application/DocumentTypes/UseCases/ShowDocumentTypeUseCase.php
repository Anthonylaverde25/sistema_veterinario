<?php
declare(strict_types=1);

namespace App\Application\DocumentTypes\UseCases;

use App\Domain\Interfaces\DocumentTypes\DocumentTypeRepositoryInterface;
use App\Domain\Entities\DocumentTypes\DocumentType;

final class ShowDocumentTypeUseCase
{
    public function __construct(
        private readonly DocumentTypeRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): DocumentType
    {
        return $this->repository->show($id);
    }
}
