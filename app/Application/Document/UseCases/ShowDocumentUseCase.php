<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

class ShowDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): Document
    {
        return $this->repository->show($id);
    }
}
