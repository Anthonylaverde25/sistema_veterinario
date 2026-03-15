<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Document\Traits;

use App\Models\DocumentType;
use App\Models\NumberSeries;
use App\Models\Partner as EloquentPartner;

trait ResolvesDocumentData
{
    /**
     * Resuelve el DocumentType desde su código
     */
    private function resolveDocumentType(string $code): DocumentType
    {
        return DocumentType::where('code', $code)->firstOrFail();
    }

    /**
     * Resuelve y genera el snapshot (foto fija) de los datos del Partner
     */
    private function resolvePartnerSnapshots(?int $partnerId): array
    {
        if (! $partnerId) {
            return [null, null];
        }

        $partner = EloquentPartner::with(['addresses'])->findOrFail($partnerId);

        $partnerSnapshot = [
            'name' => $partner->name,
            'vat_number' => $partner->vat_number,
            'email' => $partner->email,
        ];

        $address = $partner->addresses->where('is_primary', true)->first()
            ?? $partner->addresses->first();

        $billingSnapshot = $address ? [
            'address' => $address->address,
            'city' => $address->city,
            'postal_code' => $address->postal_code,
            'country' => $address->country,
        ] : [];

        return [$partnerSnapshot, $billingSnapshot];
    }

    /**
     * Resuelve la numeración automática de la serie (solo para ventas)
     * No se asigna número si el estado inicial es 'draft'
     */
    private function resolveNumbering(int $companyId, int $documentTypeId, ?int $numberSeriesId, string $operation, string $statusKey): array
    {
        if (! $numberSeriesId || $operation !== 'sale' || $statusKey === 'draft') {
            return [null, null, null];
        }

        $seriesModel = NumberSeries::lockForUpdate()->findOrFail($numberSeriesId);
        $number = $seriesModel->current_number + 1;
        $series = $seriesModel->serie;
        $year = $seriesModel->year;

        // Formato estándar: [SERIE]-[AÑO]-[NÚMERO] con 6 ceros
        $numberSerie = "{$series}-{$year}-".str_pad((string) $number, 6, '0', STR_PAD_LEFT);

        // Verificación de seguridad absoluta: verificar por las 5 columnas del índice único
        while (\App\Models\Document::where('company_id', $companyId)
            ->where('document_type_id', $documentTypeId)
            ->where('year', $year)
            ->where('series', $series)
            ->where('number', $number)
            ->exists()) {
            $number++;
            $numberSerie = "{$series}-{$year}-".str_pad((string) $number, 6, '0', STR_PAD_LEFT);
        }

        $seriesModel->update(['current_number' => $number]);

        return [$series, $number, $numberSerie];
    }
}
