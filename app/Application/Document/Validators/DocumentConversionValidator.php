<?php

namespace App\Application\Document\Validators;

use App\Application\Document\DTOs\PartialConversionData;
use App\Domain\Entities\Document\Document;
use App\Enums\DocumentTypeCode;
use InvalidArgumentException;

/**
 * Validador de reglas de negocio para la conversión de documentos.
 */
class DocumentConversionValidator
{
    private const ALLOWED_SOURCES = [
        DocumentTypeCode::DELIVERY_NOTE->value,
        DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value,
        DocumentTypeCode::QUOTE->value,
        DocumentTypeCode::PURCHASE_QUOTE->value,
        DocumentTypeCode::TICKET->value,
    ];

    private const REQUIRED_STATUS = [
        DocumentTypeCode::DELIVERY_NOTE->value => 'delivered',
        DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value => 'received',
        DocumentTypeCode::QUOTE->value => 'approved',
        DocumentTypeCode::PURCHASE_QUOTE->value => 'approved',
        DocumentTypeCode::TICKET->value => 'issued',
    ];

    /**
     * Valida si el documento origen y los datos de conversión son aptos para proceder.
     */
    public function validate(Document $source, PartialConversionData $data): void
    {
        $sourceCode = $source->getDocumentTypeCode();
        $sourceStatus = $source->getStatus()['key'] ?? '';

        // 1. Regla: No se puede convertir algo ya convertido totalmente
        if ($sourceStatus === 'converted') {
            throw new InvalidArgumentException('Este documento ya ha sido convertido totalmente.');
        }

        // 2. Regla: Solo ciertos tipos de documentos pueden ser origen
        if (! in_array($sourceCode, self::ALLOWED_SOURCES)) {
            throw new InvalidArgumentException("Tipo de documento no apto para conversión: {$sourceCode}");
        }

        // 3. Regla: Estado actual permitido
        $requiredStatus = self::REQUIRED_STATUS[$sourceCode] ?? null;
        $validPartialStatuses = ['partially_converted', 'partially_collected', 'partially_paid', 'pending_invoice', 'collected'];

        if ($sourceStatus !== $requiredStatus && ! in_array($sourceStatus, $validPartialStatuses)) {
            throw new InvalidArgumentException("El documento debe estar en un estado que permita la conversión. Estado actual: '{$sourceStatus}'");
        }

        // 4. Regla: Validar cantidades de línea si se enviaron específicas
        if (! empty($data->lines)) {
            foreach ($source->getLines() as $sourceLine) {
                foreach ($data->lines as $reqLine) {
                    if ($reqLine['source_line_id'] == $sourceLine->getId()) {
                        $qtyToProcess = (float) $reqLine['quantity'];
                        if ($qtyToProcess > $sourceLine->getPendingQuantity() + 0.0001) {
                            throw new InvalidArgumentException("Cantidad excedida en línea '{$sourceLine->getName()}'. Máximo pendiente: {$sourceLine->getPendingQuantity()}");
                        }
                    }
                }
            }
        }

        // 5. Regla: Obligatoriedad de Serie si se va a emitir la factura directamente
        if ($data->number_series_id === null && $data->status_key !== 'draft') {
            // Nota: Aquí el caso de uso intenta buscar una por defecto, 
            // pero si no hay serie configurada para el tipo destino, CreateDocumentUseCase fallará.
        }
    }
}
