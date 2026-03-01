<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Models\DocumentType;
use App\Models\Partner;
use App\Models\NumberSeries;
use Illuminate\Support\Facades\DB;

class CreateDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {
    }

    public function __invoke(array $data): Document
    {
        return DB::transaction(function () use ($data) {
            $documentType = isset($data['document_type_id'])
                ? DocumentType::findOrFail($data['document_type_id'])
                : DocumentType::where('code', $data['document_type_code'])->firstOrFail();
            $companyId = auth()->user()->active_company_id;

            // 1. Determine Operation from DocumentType module
            $operation = strtolower($documentType->module) === 'sales' ? 'sale' : 'purchase';

            // 2. Snapshots
            $partner = Partner::with(['addresses', 'contacts'])->findOrFail($data['partner_id']);
            $partnerSnapshot = [
                'name' => $partner->name,
                'vat_number' => $partner->vat_number,
                'email' => $partner->email,
            ];

            $address = $partner->addresses->where('is_primary', true)->first() ?? $partner->addresses->first();
            $billingSnapshot = $address ? [
                'address' => $address->address,
                'city' => $address->city,
                'postal_code' => $address->postal_code,
                'country' => $address->country,
            ] : [];

            // 3. Numbering
            $number = $data['number'] ?? null;
            $series = $data['series'] ?? null;
            $numberSerie = $data['number_serie'] ?? null;
            $numberSeriesId = $data['number_series_id'] ?? null;

            if ($operation === 'sale' && $numberSeriesId) {
                $seriesModel = NumberSeries::lockForUpdate()->findOrFail($numberSeriesId);
                $number = $seriesModel->current_number + 1;
                $series = $seriesModel->serie;
                $numberSerie = "{$series}-" . str_pad($number, 6, '0', STR_PAD_LEFT);

                $seriesModel->update(['current_number' => $number]);
            }

            // 4. Totals Calculation (Simplified for now, should be expanded)
            $subtotal = 0;
            $taxTotal = 0;

            foreach ($data['lines'] as $line) {
                $subtotal += $line['quantity'] * $line['unit_price'];
                // Tax logic here...
            }

            $total = $subtotal + $taxTotal;

            $documentData = [
                'company_id' => $companyId,
                'document_type_id' => $documentType->id,
                'number_series_id' => $numberSeriesId,
                'operation' => $operation,
                'partner_id' => $partner->id,
                'status' => 'draft',
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'] ?? null,
                'year' => date('Y', strtotime($data['issue_date'])),
                'series' => $series,
                'number' => $number,
                'number_serie' => $numberSerie,
                'currency_id' => $data['currency_id'] ?? 1, // Defaulting to 1 for now if not provided
                'subtotal' => $subtotal,
                'tax_total' => $taxTotal,
                'total' => $total,
                'created_by' => auth()->id(),
                'partner_snapshot' => $partnerSnapshot,
                'billing_snapshot' => $billingSnapshot,
            ];

            $documentEntity = Document::fromPrimitives($documentData);
            $createdDocument = $this->repository->create($documentEntity);

            // Handle Lines in the repository or here...
            // For now, let's assume the repository create handles basic persistence

            return $createdDocument;
        });
    }
}
