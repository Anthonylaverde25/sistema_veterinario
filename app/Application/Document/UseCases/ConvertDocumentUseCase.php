<?php

namespace App\Application\Document\UseCases;

use App\Application\Document\DTOs\PartialConversionData;
use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Enums\DocumentTypeCode;
use App\Models\DocumentType;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Caso de Uso: Conversión de Documentos 1-a-1.
 *
 * Propósito: Gestionar la transformación directa entre tipos de documentos (ej. Pedido a Albarán).
 * Controla el flujo de estados y mantiene la trazabilidad entre el documento origen y el destino.
 */
class ConvertDocumentUseCase
{
    private const ALLOWED_SOURCES = [
        DocumentTypeCode::DELIVERY_NOTE->value,
        DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value,
        DocumentTypeCode::QUOTE->value,
        DocumentTypeCode::PURCHASE_QUOTE->value,
    ];

    private const TARGET_TYPE = [
        DocumentTypeCode::DELIVERY_NOTE->value => DocumentTypeCode::INVOICE->value,
        DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value => DocumentTypeCode::PURCHASE_INVOICE->value,
        DocumentTypeCode::QUOTE->value => DocumentTypeCode::DELIVERY_NOTE->value,
        DocumentTypeCode::PURCHASE_QUOTE->value => DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value,
    ];

    private const REQUIRED_STATUS = [
        DocumentTypeCode::DELIVERY_NOTE->value => 'delivered',
        DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value => 'received',
        DocumentTypeCode::QUOTE->value => 'approved',
        DocumentTypeCode::PURCHASE_QUOTE->value => 'approved',
    ];

    public function __construct(
        private readonly DocumentRepositoryInterface $repository,
        private readonly CreateDocumentUseCase $createUseCase,
        private readonly \App\Application\Partner\UseCases\PromotePartnerToClientUseCase $promotePartnerUseCase,
        private readonly \App\Domain\Interfaces\Document\PaymentRepositoryInterface $paymentRepository,
    ) {}

    /**
     * Convierte un documento (total o parcialmente) en su sucesor.
     */
    public function execute(PartialConversionData $data): Document
    {
        $source = $this->repository->show($data->source_id);
        $sourceCode = $source->getDocumentTypeCode();
        $sourceStatus = $source->getStatus()['key'] ?? '';

        // ── Validaciones de negocio ───────────────────────────────────────
        if ($sourceStatus === 'converted') {
            throw new InvalidArgumentException('Este documento ya ha sido convertido totalmente.');
        }

        if (! in_array($sourceCode, self::ALLOWED_SOURCES)) {
            throw new InvalidArgumentException("Tipo de documento no apto para conversión: {$sourceCode}");
        }

        $requiredStatus = self::REQUIRED_STATUS[$sourceCode];
        $validPartialStatuses = ['partially_converted', 'partially_collected', 'partially_paid', 'pending_invoice'];

        if ($sourceStatus !== $requiredStatus && ! in_array($sourceStatus, $validPartialStatuses)) {
            throw new InvalidArgumentException("El documento debe estar en un estado que permita la conversión. Estado actual: '{$sourceStatus}'");
        }

        return DB::transaction(function () use ($source, $sourceCode, $data) {

            // 0. PROMOCIÓN DE PARTNER
            if ($data->partner_data && ($sourceCode === DocumentTypeCode::QUOTE->value || $sourceCode === DocumentTypeCode::PURCHASE_QUOTE->value)) {
                $this->promotePartnerUseCase->execute(
                    $source->getPartnerId(),
                    $data->partner_data['vat_number'] ?? null,
                    $data->partner_data['cif'] ?? null,
                    $data->partner_data['type'] ?? null,
                    $data->partner_data['address'] ?? null
                );
            }

            // 1. Determinar líneas a procesar y calcular saldos
            $targetLines = [];
            $allLinesConverted = true;

            foreach ($source->getLines() as $sourceLine) {
                $sourceLineId = $sourceLine->getId();

                // Buscar si el usuario envió una cantidad específica para esta línea
                $requestedQty = null;
                foreach ($data->lines as $reqLine) {
                    if ($reqLine['source_line_id'] == $sourceLineId) {
                        $requestedQty = (float) $reqLine['quantity'];
                        break;
                    }
                }

                // Si no se envió cantidad para esta línea, ver si procesamos todo el pendiente o nada
                // En conversiones parciales, si no viene en el mapa, es 0.
                // En conversiones totales (array lines vacío), procesamos todo el pendiente.
                if (empty($data->lines)) {
                    $qtyToProcess = $sourceLine->getPendingQuantity();
                } else {
                    $qtyToProcess = $requestedQty ?? 0;
                }

                if ($qtyToProcess > 0) {
                    if ($qtyToProcess > $sourceLine->getPendingQuantity() + 0.0001) {
                        throw new InvalidArgumentException("Cantidad excedida en línea '{$sourceLine->getName()}'. Máximo pendiente: {$sourceLine->getPendingQuantity()}");
                    }

                    // Preparar línea para el documento destino
                    $targetLines[] = [
                        'item_id' => $sourceLine->getItemId(),
                        'name' => $sourceLine->getName(),
                        'quantity' => $qtyToProcess,
                        'unit_price' => $sourceLine->getUnitPrice(),
                        'discount_percentage' => $sourceLine->getDiscountPercent(),
                        'tax_ids' => $sourceLine->getTaxes()->map(fn ($t) => $t->getTaxRateId())->filter()->values()->toArray(),
                        'source_line_id' => $sourceLineId,
                        'source_document_id' => $source->getId(),
                    ];

                    // Actualizar cantidad procesada en el origen (Eloquent directo para rapidez en transacción)
                    \App\Models\DocumentLine::where('id', $sourceLineId)->increment('processed_quantity', $qtyToProcess);
                }

                // Verificar si después de este incremento la línea queda cerrada
                $updatedLine = \App\Models\DocumentLine::find($sourceLineId);
                if ($updatedLine->quantity - $updatedLine->processed_quantity > 0.0001) {
                    $allLinesConverted = false;
                }
            }

            if (empty($targetLines)) {
                throw new InvalidArgumentException('No se han seleccionado cantidades para convertir.');
            }

            // 2. Crear documento destino
            $targetTypeCode = self::TARGET_TYPE[$sourceCode];
            $numberSeriesId = $data->number_series_id;

            if ($numberSeriesId === null && $data->status_key !== 'draft') {
                $documentType = DocumentType::where('code', $targetTypeCode)->first();
                if ($documentType) {
                    $defaultSeries = $documentType->numberSeries()->where('company_id', $source->getCompanyId())->first();
                    $numberSeriesId = $defaultSeries?->id;
                }
            }

            $targetData = new CreateDocumentData(
                company_id: $source->getCompanyId(),
                document_type_code: $targetTypeCode,
                item_type: $source->getItemType(),
                partner_id: $source->getPartnerId(),
                issue_date: now()->toDateString(),
                lines: $targetLines,
                created_by: $data->created_by,
                number_series_id: $numberSeriesId,
                status_key: $data->status_key,
                is_issued_flag: $data->status_key === 'issued',
                parent_ids: [$source->getId()],
            );

            $newDocument = $this->createUseCase->execute($targetData);

            // 3. Herencia de Pagos (Albarán -> Factura)
            if (in_array($sourceCode, [DocumentTypeCode::DELIVERY_NOTE->value, DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value], true)) {
                $this->inheritPaymentsFromSource($source, $newDocument);
            }

            // 4. Actualizar estado del documento origen (Protocolo Maestro)
            $isDelivery = in_array($sourceCode, [DocumentTypeCode::DELIVERY_NOTE->value, DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value], true);

            if ($isDelivery) {
                // Si es un Albarán, el flujo es: Entregado -> Pendiente de Facturar (si es parcial) -> Facturado (si es total)
                $finalStatus = 'invoiced';
                $partialStatus = 'pending_invoice';
            } else {
                // Para presupuestos u otros pedidos
                $finalStatus = 'converted';
                $partialStatus = 'partially_converted';
            }

            $newStatus = $allLinesConverted ? $finalStatus : $partialStatus;
            $this->repository->update($source->updateFrom(new UpdateDocumentData(status_key: $newStatus)));

            // Recargar el documento destino para que incluya los pagos heredados en el retorno
            return $this->repository->show($newDocument->getId());
        });
    }

    /**
     * Lógica de Herencia de Pagos: "Succiona" los abonos del origen hacia el destino.
     */
    private function inheritPaymentsFromSource(Document $source, Document $target): void
    {
        $sourceTotalPaid = (float) $source->getTotalPaid();
        if ($sourceTotalPaid <= 0) {
            return;
        }

        // Calcular cuánto del pago del origen ya ha sido consumido por otros sucesores (facturas previas)
        $alreadyInherited = collect($source->getSuccessors())
            ->filter(fn($child) => in_array($child['document_type_code'], [DocumentTypeCode::INVOICE->value, DocumentTypeCode::PURCHASE_INVOICE->value]))
            ->sum('total_paid');

        $availableToInherit = max(0, $sourceTotalPaid - $alreadyInherited);

        if ($availableToInherit > 0) {
            // Heredamos el máximo posible: o el total de la factura o el saldo disponible del padre
            $amountToInherit = min($target->getTotal(), $availableToInherit);

            if ($amountToInherit > 0) {
                $paymentData = new \App\Domain\Entities\Payment\DTOs\CreatePaymentData(
                    amount: $amountToInherit,
                    payment_date: now()->toDateString(),
                    payment_method_id: null, // Compensación interna
                    reference: "Compensación automática desde Albarán #" . ($source->getNumberSerie() ?? $source->getId()),
                    notes: "Pago heredado del documento origen durante la certificación por líneas."
                );

                $payment = \App\Domain\Entities\Payment\DocumentPayment::create(
                    $target->getId(),
                    $target->getCompanyId(),
                    auth()->id() ?? 1,
                    $paymentData
                );

                $this->paymentRepository->create($payment);

                // IMPORTANTE: Al heredar el pago, la factura podría cambiar su propio estado (ej: a Pagada)
                // Esto se maneja en el RecordPaymentUseCase, pero aquí como es interno, 
                // el reload final en execute() ya traerá el balance y estado correcto.
            }
        }
    }
}
