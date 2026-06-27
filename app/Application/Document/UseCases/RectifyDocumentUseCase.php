<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Enums\DocumentTypeCode;
use App\Models\CancellationReason;
use App\Models\DocumentCancellation;
use App\Models\DocumentType;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Caso de Uso: Rectificación / Anulación de Documentos de Venta.
 *
 * Propósito: Gestionar la anulación de facturas de venta emitidas (INV/TKT)
 * creando el correspondiente documento de Factura Rectificativa (CRN)
 * y enlazándolo mediante la relación de rectificación.
 */
class RectifyDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository,
        private readonly CreateDocumentUseCase $createUseCase,
        private readonly UpdateDocumentUseCase $updateUseCase
    ) {}

    /**
     * Rectifica un documento de venta (totalmente).
     */
    public function execute(
        int $sourceId,
        ?int $numberSeriesId = null,
        ?string $note = null,
        ?int $reasonId = null,
        int $userId = 1,
        ?int $rectificationTypeId = null,
        ?int $rectificationModalityId = null,
        ?array $serialComments = null
    ): Document {
        return DB::transaction(function () use ($sourceId, $numberSeriesId, $note, $reasonId, $userId, $rectificationTypeId, $rectificationModalityId, $serialComments) {
            $source = $this->repository->show($sourceId);
            $sourceCode = $source->getDocumentTypeCode();
            $statusKey = $source->getStatus()['key'] ?? '';
            $reason = CancellationReason::find($reasonId);

            // 1. Validar tipo de documento
            if (! in_array($sourceCode, [DocumentTypeCode::INVOICE->value, DocumentTypeCode::TICKET->value], true)) {
                throw new InvalidArgumentException('Solo se pueden rectificar facturas o tickets de venta.');
            }

            // 2. Validar que esté emitido
            if (! in_array($statusKey, ['issued', 'partially_collected', 'collected'], true)) {
                throw new InvalidArgumentException('Solo se pueden rectificar facturas en estado emitida, cobrada o parcialmente cobrada.');
            }

            // 3. Mapear líneas para la Factura Rectificativa (CRN)
            $lines = [];
            foreach ($source->getLines() as $line) {
                $lineMeta = $line->getMeta() ?? [];

                $serialNumbers = $lineMeta['serial_numbers'] ?? [];
                if (!empty($serialNumbers) && !empty($serialComments)) {
                    $commentsForLine = [];
                    foreach ($serialNumbers as $sn) {
                        if (isset($serialComments[$sn])) {
                            $commentsForLine[$sn] = $serialComments[$sn];
                        }
                    }
                    if (!empty($commentsForLine)) {
                        $lineMeta['serial_comments'] = $commentsForLine;
                    }
                }

                $lines[] = array_merge([
                    'item_id' => $line->getItemId(),
                    'name' => $line->getName(),
                    'quantity' => $line->getQuantity(),
                    'unit_price' => $line->getUnitPrice(),
                    'discount_percent' => $line->getDiscountPercent(),
                    'tax_rates' => $line->getTaxes()->map(fn ($t) => $t->getTaxRateId())->filter()->values()->toArray(),
                    'source_line_id' => $line->getId(),
                    'source_document_id' => $source->getId(),
                    'store_id' => $line->getStoreId(),
                ], $lineMeta);
            }

            if (empty($lines)) {
                throw new InvalidArgumentException('El documento no contiene líneas válidas para rectificar.');
            }

            // 4. Resolver serie de numeración por defecto para CRN si no viene especificada
            if ($numberSeriesId === null) {
                $documentType = DocumentType::where('code', DocumentTypeCode::CREDIT_NOTE->value)->first();
                if ($documentType) {
                    $defaultSeries = $documentType->numberSeries()->where('company_id', $source->getCompanyId())->first();
                    $numberSeriesId = $defaultSeries?->id;
                }
            }

            // 5. Crear DTO para el documento de rectificación (CRN)
            $targetData = new CreateDocumentData(
                company_id: $source->getCompanyId(),
                document_type_code: DocumentTypeCode::CREDIT_NOTE->value,
                item_type: $source->getItemType(),
                partner_id: $source->getPartnerId(),
                issue_date: now()->toDateString(),
                lines: $lines,
                created_by: $userId,
                number_series_id: $numberSeriesId,
                status_key: 'issued', // Se emite inmediatamente
                is_issued_flag: true,
                notes: 'Rectificación de factura #'.($source->getNumberSerie() ?? $source->getId()).' | Motivo: '.($reason->reason ?? 'N/A').($note ? " | Nota: $note" : ''),
                currency_id: $source->getCurrencyId(),
                exchange_rate: (float) $source->getExchangeRate(),
                parent_ids: [$source->getId()],
            );

            // 6. Crear documento CRN
            $rectifiedDocument = $this->createUseCase->execute($targetData);

            // 7. Enlazar documentos mediante relación de rectificación
            $this->repository->addLink($source->getId(), $rectifiedDocument->getId(), 'rectification', [
                'reason' => $reason,
                'rectified_at' => now()->toDateTimeString(),
            ]);

            // 8. Actualizar estado del documento origen a 'cancelled' (Anulada / Cancelada)
            $this->updateUseCase->execute($source->getId(), new UpdateDocumentData(
                status_key: 'cancelled',
                updated_by: $userId
            ));

            if ($rectifiedDocument->cancelled()) {
                DocumentCancellation::create([
                    'document_id' => $source->getId(),
                    'reason_id' => $reasonId,
                    'rectification_type_id' => $rectificationTypeId,
                    'rectification_modality_id' => $rectificationModalityId,
                    'cancelled_by' => $userId,
                ]);
            }

            return $rectifiedDocument;
        });
    }
}
