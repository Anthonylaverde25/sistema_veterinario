<?php

namespace App\Domain\Services\Document;

use App\Models\DocumentType;

class DocumentStatusService
{
    /**
     * Resuelve el DocumentType desde su código
     */
    public function resolveTypeByCode(string $code): DocumentType
    {
        return DocumentType::where('code', $code)->firstOrFail();
    }

    /**
     * Resuelve el ID del estado según la clave (key) y el tipo de documento
     */
    public function resolveStatusId(DocumentType $documentType, string $statusKey): int
    {
        $status = $documentType->statuses()->where('key', $statusKey)->first();

        if (! $status) {
            throw new \InvalidArgumentException("Status '{$statusKey}' is not valid for document type '{$documentType->name}'");
        }

        return $status->id;
    }

    /**
     * Determina la operación (sale/purchase) basada en el módulo
     */
    public function determineOperation(DocumentType $documentType): string
    {
        return strtolower($documentType->module) === 'sales' ? 'sale' : 'purchase';
    }
}
