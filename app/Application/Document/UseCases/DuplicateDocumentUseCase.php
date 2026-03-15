<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

class DuplicateDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {}

    /**
     * Executes the duplication of a document.
     * The repository handle the physical cloning and resetting of sensitive fields.
     */
    public function execute(int $id): Document
    {
        $originalDocument = $this->repository->show($id);
        
        return $this->repository->duplicate($originalDocument);
    }
}
