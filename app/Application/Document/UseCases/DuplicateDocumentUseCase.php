<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

/**
 * Caso de Uso: Clonación de Documentos.
 * 
 * Propósito: Gestionar la duplicación de documentos existentes.
 * Crea una nueva instancia en estado 'borrador' copiando líneas y configuraciones 
 * para agilizar la creación de documentos similares o recurrentes.
 */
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
