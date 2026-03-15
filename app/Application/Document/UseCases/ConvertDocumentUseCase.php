<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Models\DocumentType;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ConvertDocumentUseCase
{
    /** Códigos de tipo que representan documentos origen permitidos para conversión (albaranes y presupuestos). */
    private const ALLOWED_SOURCES = ['DLV', 'PDLV', 'QUO', 'PQUO'];

    /** Mapa: código origen → código destino. */
    private const TARGET_TYPE = [
        'DLV' => 'INV',
        'PDLV' => 'PINV',
        'QUO' => 'DLV',
        'PQUO' => 'PDLV',
    ];

    /** Estado requerido en el origen para poder convertirlo. */
    private const REQUIRED_STATUS = [
        'DLV' => 'delivered',
        'PDLV' => 'received',
        'QUO' => 'approved',
        'PQUO' => 'approved',
    ];

    public function __construct(
        private readonly DocumentRepositoryInterface $repository,
        private readonly CreateDocumentUseCase $createUseCase,
        private readonly UpdateDocumentUseCase $updateUseCase,
        private readonly \App\Application\Partner\UseCases\PromotePartnerToClientUseCase $promotePartnerUseCase,
    ) {}

    /**
     * Convierte un albarán entregado/recibido o presupuesto en su correspondiente factura o albarán.
     *
     * @param  int  $sourceId  ID del albarán/presupuesto origen.
     * @param  int  $createdBy  ID del usuario que realiza la conversión.
     * @param  int|null  $numberSeriesId  Serie de numeración para el nuevo documento.
     * @param  string  $statusKey  Estado inicial del nuevo documento (por defecto draft).
     * @param  array|null  $partnerData  Datos adicionales del partner para promoción (VAT, CIF).
     * @return Document El documento recién creado.
     *
     * @throws InvalidArgumentException Si el documento origen no es válido para conversión.
     */
    public function execute(int $sourceId, int $createdBy, ?int $numberSeriesId = null, string $statusKey = 'issued', ?array $partnerData = null): Document
    {
        $source = $this->repository->show($sourceId);

        $sourceCode = $source->getDocumentTypeCode();
        $sourceStatus = $source->getStatus()['key'] ?? '';

        // ── Validaciones de negocio ───────────────────────────────────────
        if (! in_array($sourceCode, self::ALLOWED_SOURCES)) {
            throw new InvalidArgumentException(
                "Solo se pueden convertir albaranes o presupuestos aprobados. Tipo recibido: {$sourceCode}"
            );
        }

        $requiredStatus = self::REQUIRED_STATUS[$sourceCode];
        if ($sourceStatus !== $requiredStatus) {
            throw new InvalidArgumentException(
                "El documento debe estar en estado '{$requiredStatus}' para poder ser convertido. Estado actual: '{$sourceStatus}'"
            );
        }

        // ── Transacción atómica: actualizar partner (si procede) + crear documento + actualizar origen ────────
        return DB::transaction(function () use ($source, $sourceCode, $sourceId, $createdBy, $numberSeriesId, $statusKey, $partnerData) {

            // 0. PROMOCIÓN DE PARTNER SI ES NECESARIO (QUO -> DLV)
            if ($partnerData && ($sourceCode === 'QUO' || $sourceCode === 'PQUO')) {
                $this->promotePartnerUseCase->execute(
                    $source->getPartnerId(),
                    $partnerData['vat_number'] ?? null,
                    $partnerData['cif'] ?? null,
                    $partnerData['type'] ?? null,
                    $partnerData['address'] ?? null
                );
            }

            // 1. Construir líneas para el nuevo documento
            $lines = $source->getLines()->map(fn ($line) => [
                'item_id' => $line->getItemId(),
                'name' => $line->getName(),
                'quantity' => $line->getQuantity(),
                'unit_price' => $line->getUnitPrice(),
                'discount_percentage' => $line->getDiscountPercentage(),
                // DocumentLineTax is a domain entity — use getTaxRateId() not array pluck
                'tax_ids' => $line->getTaxes()
                    ->map(fn ($tax) => $tax->getTaxRateId())
                    ->filter()
                    ->values()
                    ->toArray(),
            ])->toArray();

            // Resolve number series if missing
            $targetTypeCode = self::TARGET_TYPE[$sourceCode];
            if ($numberSeriesId === null && $statusKey !== 'draft') {
                $documentType = DocumentType::where('code', $targetTypeCode)->first();
                if ($documentType) {
                    $defaultSeries = $documentType->numberSeries()
                        ->where('company_id', $source->getCompanyId())
                        ->first();
                    $numberSeriesId = $defaultSeries?->id;
                }
            }

            // 2. Crear la factura a partir de los datos del albarán
            $invoiceData = new CreateDocumentData(
                company_id: $source->getCompanyId(),
                document_type_code: $targetTypeCode,
                item_type: $source->getItemType(),
                partner_id: $source->getPartnerId(),
                issue_date: now()->toDateString(),
                lines: $lines,
                created_by: $createdBy,
                number_series_id: $numberSeriesId,      // Se pasa para resolver su auto-asignacion o guardado
                due_date: $source->getDueDate(),
                document_status_id: null,
                status_key: $statusKey,                 // Aplica estado recibido
                is_issued_flag: $statusKey === 'issued',
                notes: $source->getNotes(),
                currency_id: $source->getCurrencyId(),
                exchange_rate: $source->getExchangeRate(),
                parent_ids: [$sourceId],
            );

            return $this->createUseCase->execute($invoiceData);
        });
    }
}
