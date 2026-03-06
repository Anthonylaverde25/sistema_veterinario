<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

class UpdateDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, UpdateDocumentData $data): Document
    {
        $existing = $this->repository->show($id);
        $updated = $existing->updateFrom($data);
        return $this->repository->update($updated);
    }
}
