<?php

namespace App\Domain\Services\Document;

use App\Domain\Entities\Document\Document;
use App\Models\Document as EloquentDocument;
use App\Models\NumberSeries;
use Illuminate\Support\Facades\DB;

class DocumentNumberingService
{
    /**
     * Aplica la numeración oficial a la entidad Document y sincroniza referencias externas.
     */
    public function applyNumbering(Document $document): Document
    {
        $operation = $document->getOperation();
        $statusKey = $document->getStatusKey() ?? 'draft';
        $numberSeriesId = $document->getNumberSeriesId();

        // Estados que REQUIEREN numeración oficial (legal/correlativa)
        $statusesRequiringNumber = ['issued', 'delivered', 'received', 'approved'];

        // 1. Generamos número correlativo SOLO si:
        // - Tenemos una serie seleccionada.
        // - Es una operación de venta.
        // - El estado actual requiere numeración.
        // - El documento NO tiene un número ya asignado (Evitar re-asignación).
        if ($numberSeriesId && 
            $operation === 'sale' && 
            in_array($statusKey, $statusesRequiringNumber) && 
            ($document->getNumber() === null || $document->getNumberSeriesId() !== $numberSeriesId)
        ) {
            [$series, $number, $numberSerie] = $this->generateSequentialNumber(
                $document->getCompanyId(),
                $document->getDocumentTypeId(),
                $numberSeriesId
            );
            $document = $document->withNumbering($series, $number, $numberSerie, $numberSeriesId);
        }

        // 2. Sincronizamos referencia externa (especialmente para compras)
        // ... (resto del método igual)
        $finalNumberSerie = $this->syncExternalReference(
            $operation,
            $document->getExternalReference(),
            $document->getNumberSerie()
        );

        if ($finalNumberSerie !== $document->getNumberSerie()) {
            $document = $document->withNumbering(
                $document->getSeries(),
                $document->getNumber(),
                $finalNumberSerie
            );
        }

        return $document;
    }

    /**
     * Lógica interna de generación de números correlativos con bloqueo de tabla.
     */
    private function generateSequentialNumber(int $companyId, int $documentTypeId, int $numberSeriesId): array
    {
        return DB::transaction(function () use ($companyId, $documentTypeId, $numberSeriesId) {
            $seriesModel = NumberSeries::lockForUpdate()->findOrFail($numberSeriesId);
            $number = $seriesModel->current_number + 1;
            $series = $seriesModel->serie;
            $year = $seriesModel->year;

            $numberSerie = "{$series}-{$year}-" . str_pad((string) $number, 6, '0', STR_PAD_LEFT);

            // Verificación de unicidad física
            while (EloquentDocument::where('company_id', $companyId)
                ->where('document_type_id', $documentTypeId)
                ->where('year', $year)
                ->where('series', $series)
                ->where('number', $number)
                ->exists()) {
                $number++;
                $numberSerie = "{$series}-{$year}-" . str_pad((string) $number, 6, '0', STR_PAD_LEFT);
            }

            $seriesModel->update(['current_number' => $number]);

            return [$series, $number, $numberSerie];
        });
    }

    /**
     * Sincroniza la referencia externa para compras.
     */
    private function syncExternalReference(string $operation, ?string $externalReference, ?string $currentNumberSerie): ?string
    {
        if ($operation === 'purchase' && ! empty($externalReference)) {
            return $externalReference;
        }

        return $currentNumberSerie;
    }
}
