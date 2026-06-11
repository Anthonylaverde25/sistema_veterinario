<?php

declare(strict_types=1);

namespace App\Application\Document\UseCases;

use App\Application\Document\DTOs\BatchConvertDocumentsData;
use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Enums\DocumentTypeCode;
use App\Models\DocumentType;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Caso de Uso: Facturación Agrupada (Batch Billing).
 *
 * Propósito: Orquestar la consolidación de múltiples albaranes (DLV/PDLV) en una única factura (INV/PINV).
 * Valida la consistencia entre los documentos (mismo partner, tipo de ítem y operación) y delega
 * la validación de facturabilidad a la Entidad de Dominio.
 */
class BatchConvertDocumentsUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository,
        private readonly CreateDocumentUseCase $createUseCase,
    ) {}

    public function execute(BatchConvertDocumentsData $data): Document
    {
        if (empty($data->source_ids)) {
            throw new InvalidArgumentException('Debe seleccionar al menos un documento para facturar.');
        }

        /** @var Document[] $sources */
        $sources = array_map(fn ($id) => $this->repository->show($id), $data->source_ids);

        // ── Validaciones de consistencia ───────────────────────────────────
        $firstSource = $sources[0];
        $partnerId = $firstSource->getPartnerId();
        $itemType = $firstSource->getItemType();
        $companyId = $firstSource->getCompanyId();
        $operation = $firstSource->getOperation();

        foreach ($sources as $source) {
            if ($source->getPartnerId() !== $partnerId) {
                throw new InvalidArgumentException('Todos los documentos deben pertenecer al mismo Partner.');
            }
            if ($source->getItemType() !== $itemType) {
                throw new InvalidArgumentException('No se pueden agrupar documentos de distinto tipo (Productos vs Servicios).');
            }
            if ($source->getOperation() !== $operation) {
                throw new InvalidArgumentException('No se pueden agrupar documentos de distintas operaciones (Venta vs Compra).');
            }

            // Centralized Domain Validation
            if (! $source->canBeInvoiced()) {
                dd([
                    'id' => $source->getId(),
                    'type_code' => $source->getDocumentTypeCode(),
                    'status_key' => $source->getStatusKey(),
                    'number_serie' => $source->getNumberSerie(),
                    'operation' => $source->getOperation(),
                    'lines' => $source->getLines()->map(fn ($l) => [
                        'qty' => $l->getQuantity(),
                        'proc_qty' => $l->getProcessedQuantity(),
                    ])->toArray(),
                ]);
                throw new InvalidArgumentException("El albarán #{$source->getId()} ({$source->getNumberSerie()}) no cumple los requisitos para ser facturado (Estado inválido, falta numeración o no hay líneas pendientes).");
            }
        }

        // ── Transacción ───────────────────────────────────────────────────
        return DB::transaction(function () use ($sources, $firstSource, $data, $itemType, $companyId, $partnerId) {

            // 1. Consolidar líneas (agrupar por item_id e impuestos si coinciden)
            // Por simplicidad en esta primera versión, simplemente concatenamos todas las líneas
            $consolidatedLines = [];
            foreach ($sources as $source) {
                foreach ($source->getLines() as $line) {
                    $consolidatedLines[] = [
                        'item_id' => $line->getItemId(),
                        'name' => $line->getName(),
                        'quantity' => $line->getQuantity(),
                        'unit_price' => $line->getUnitPrice(),
                        'discount_percentage' => $line->getDiscountPercent(),
                        'tax_rates' => $line->getTaxes()
                            ->map(fn ($tax) => $tax->getTaxRateId())
                            ->filter()
                            ->values()
                            ->toArray(),
                        'source_document_id' => $source->getId(),
                    ];
                }
            }

            // 2. Determinar tipo de destino e serie
            $targetTypeCode = $firstSource->getDocumentTypeCode() === DocumentTypeCode::DELIVERY_NOTE->value ? DocumentTypeCode::INVOICE->value : DocumentTypeCode::PURCHASE_INVOICE->value;
            $numberSeriesId = $data->number_series_id;

            if ($numberSeriesId === null && $data->status_key !== 'draft') {
                $documentType = DocumentType::where('code', $targetTypeCode)->first();
                if ($documentType) {
                    $defaultSeries = $documentType->numberSeries()
                        ->where('company_id', $companyId)
                        ->first();
                    $numberSeriesId = $defaultSeries?->id;
                }
            }

            // 3. Crear la factura agrupada
            $invoiceData = new CreateDocumentData(
                company_id: $companyId,
                document_type_code: $targetTypeCode,
                item_type: $itemType,
                partner_id: $partnerId,
                issue_date: now()->toDateString(),
                lines: $consolidatedLines,
                created_by: $data->created_by,
                number_series_id: $numberSeriesId,
                due_date: null, // Podría calcularse según condiciones del partner
                status_key: $data->status_key,
                is_issued_flag: $data->status_key === 'issued',
                notes: 'Factura agrupada de los albaranes: '.implode(', ', array_map(fn ($s) => $s->getNumberSerie() ?? '#'.$s->getId(), $sources)),
                currency_id: $firstSource->getCurrencyId(),
                exchange_rate: $firstSource->getExchangeRate(),
                parent_ids: $data->source_ids,
            );

            return $this->createUseCase->execute($invoiceData);
        });
    }
}
