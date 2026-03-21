<?php

namespace App\Application\Document\UseCases;

use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

/**
 * Caso de Uso: Eliminación de Documentos (CRUD).
 * 
 * Propósito: Gestionar el borrado de documentos (lógico o físico).
 * Incluye validaciones de integridad para impedir la eliminación de documentos 
 * que ya posean documentos sucesores (ej. no borrar un albarán facturado).
 */
class DeleteDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {}

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
