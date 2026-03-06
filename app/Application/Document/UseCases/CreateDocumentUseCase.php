<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

class CreateDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {
    }

    public function execute(CreateDocumentData $data): Document
    {
        $entity = Document::create($data);
        return $this->repository->create($entity);
    }
}
