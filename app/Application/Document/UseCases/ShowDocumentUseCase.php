<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

/**
 * Caso de Uso: Visualización de Detalle (Show).
 * 
 * Propósito: Recuperar la vista detallada de un único documento.
 * Asegura la carga de todas las relaciones críticas (líneas, impuestos, 
 * predecesores y sucesores) para una representación completa.
 */
class ShowDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {}

    public function __invoke(int $id): Document
    {
        return $this->repository->show($id);
    }
}
