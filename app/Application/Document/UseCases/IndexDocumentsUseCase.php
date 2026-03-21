<?php

namespace App\Application\Document\UseCases;

use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

/**
 * Caso de Uso: Listado de Documentos (Index).
 * 
 * Propósito: Orquestar consultas y listados.
 * Aplica los filtros dinámicos (tipo, operación, estado, facturabilidad) 
 * para retornar colecciones paginadas hacia la capa de presentación.
 */
class IndexDocumentsUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {}

    public function __invoke(array $filters = []): array
    {
        return $this->repository->index($filters);
    }
}
