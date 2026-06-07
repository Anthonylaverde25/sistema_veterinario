<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Exceptions\DocumentImmutableException;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

/**
 * Caso de Uso: Actualización de Documentos (CRUD).
 *
 * Propósito: Gestionar la edición de documentos existentes.
 * Permite la modificación de líneas y cabeceras, recalculando totales
 * y sincronizando cambios con la capa de persistencia.
 */
class UpdateDocumentUseCase
{
    /**
     * Estados terminales o de ejecución donde el documento es inmutable para cambios críticos.
     * Solo se permiten acciones compensatorias (devoluciones, rectificativas).
     */
    private const IMMUTABLE_STATES = [
        'delivered',
        'received',
        'issued',
        'pending_invoice',
        'collected',
        'paid',
        'partially_collected',
        'partially_paid',
        'invoiced',
        'rejected',
        'cancelled',
    ];

    /**
     * Estados de revisión donde solo se permite cambiar el status_key o campos no críticos,
     * pero no modificar líneas ni partner.
     */
    private const STATUS_ONLY_STATES = [
        'validated',
        'ready',
        'shipped',
    ];

    public function __construct(
        private readonly DocumentRepositoryInterface $repository,
        private readonly \App\Application\Document\Services\DocumentStockService $documentStockService
    ) {}

    public function execute(int $id, UpdateDocumentData $data): Document
    {
        $existing = $this->repository->show($id);
        $currentStatusKey = $existing->getStatus()['key'] ?? 'draft';

        // 1. Completely immutable documents: reject any edit with lines/partner/dates
        if (in_array($currentStatusKey, self::IMMUTABLE_STATES)) {
            $hasSubstantiveChanges = $data->lines !== null
                || $data->partner_id !== null
                || $data->issue_date !== null
                || $data->due_date !== null
                || $data->currency_id !== null
                || $data->exchange_rate !== null;

            if ($hasSubstantiveChanges) {
                throw new DocumentImmutableException(
                    $currentStatusKey,
                    $existing->getDocumentTypeName() ?? ''
                );
            }
        }

        // 2. Status-only states: allow status transitions but block line/partner edits
        if (in_array($currentStatusKey, self::STATUS_ONLY_STATES)) {
            $hasSubstantiveChanges = $data->lines !== null
                || $data->partner_id !== null;

            if ($hasSubstantiveChanges) {
                throw new DocumentImmutableException(
                    $currentStatusKey,
                    $existing->getDocumentTypeName() ?? ''
                );
            }
        }

        // 3. Draft rollback protection: prevent reverting if children exist
        if ($data->status_key === 'draft' && $currentStatusKey !== 'draft') {
            if ($this->repository->hasChildren($id)) {
                throw new \RuntimeException(
                    'No se puede revertir a borrador porque el documento ya tiene documentos hijos asociados (ej. albaranes o facturas).'
                );
            }
        }

        // 4. Draft: allow everything
        $updated = $existing->updateFrom($data);

        $result = $this->repository->update($updated);

        // Afectación de stock en base a cambio de estado
        $eloquentDoc = \App\Models\Document::with(['lines', 'documentType', 'status'])->findOrFail($result->getId());
        $this->documentStockService->handleStockImpact($eloquentDoc, $currentStatusKey);

        return $result;
    }
}
