<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Enums\DocumentTypeCode;
use InvalidArgumentException;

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

        $documentTypeCode = $originalDocument->getDocumentTypeCode();
        if (in_array($documentTypeCode, [DocumentTypeCode::CREDIT_NOTE->value, DocumentTypeCode::PURCHASE_CREDIT_NOTE->value], true)) {
            throw new InvalidArgumentException('No se pueden duplicar facturas rectificativas o notas de crédito.');
        }

        return $this->repository->duplicate($originalDocument);
    }
}
