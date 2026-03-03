<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Models\DocumentType;
use App\Models\Partner;
use App\Models\NumberSeries;
use App\Models\TaxRate;
use App\Models\Document as EloquentDocument;
use App\Models\DocumentTaxSummary as EloquentDocumentTaxSummary;
use App\Infrastructure\Persistence\Mappers\Document\DocumentMapper;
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

            // 4. Determine status
            $status = $data['status'] ?? 'draft';

            // 5. Create document header with placeholder totals
            $eloquentDocument = EloquentDocument::create([
                'company_id' => $companyId,
                'document_type_id' => $documentType->id,
                'number_series_id' => $numberSeriesId,
                'operation' => $operation,
                'partner_id' => $partner->id,
                'status' => $status,
                'issued_by' => $status === 'issued' ? auth()->id() : null,
                'issued_at' => $status === 'issued' ? now() : null,
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'] ?? null,
                'year' => date('Y', strtotime($data['issue_date'])),
                'series' => $series,
                'number' => $number,
                'number_serie' => $numberSerie,
                'currency_id' => $data['currency_id'] ?? 1,
                'subtotal' => 0,
                'tax_total' => 0,
                'total' => 0,
                'created_by' => auth()->id(),
                'partner_snapshot' => $partnerSnapshot,
                'billing_snapshot' => $billingSnapshot,
                'notes' => $data['notes'] ?? null,
            ]);

            // 5. Process lines, line taxes, and accumulate totals
            $documentSubtotal = 0;
            $documentTaxTotal = 0;
            $documentDiscountTotal = 0;
            $taxSummaryAccumulator = []; // keyed by tax_rate_id

            $position = 1;
            foreach ($data['lines'] as $lineData) {
                $quantity = (float) $lineData['quantity'];
                $unitPrice = (float) $lineData['unit_price'];
                $discountPercentage = (float) ($lineData['discount_percentage'] ?? 0);

                $lineSubtotal = $quantity * $unitPrice;
                $discountAmount = $lineSubtotal * ($discountPercentage / 100);
                $taxableBase = $lineSubtotal - $discountAmount;

                // Create the document line
                $eloquentLine = $eloquentDocument->lines()->create([
                    'item_id' => $lineData['item_id'] ?? null,
                    'position' => $position++,
                    'name' => $lineData['name'],
                    'description' => $lineData['description'] ?? null,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_percent' => $discountPercentage,
                    'discount_amount' => $discountAmount,
                    'line_subtotal' => $taxableBase,
                    'tax_amount' => 0, // will be updated after processing taxes
                    'line_total' => $taxableBase, // will be updated after processing taxes
                ]);

                // Process taxes for this line
                $lineTaxAmount = 0;
                $taxRateIds = $lineData['tax_rates'] ?? [];

                if (!empty($taxRateIds)) {
                    $taxRates = TaxRate::with('taxType')->whereIn('id', $taxRateIds)->get();

                    foreach ($taxRates as $taxRate) {
                        $taxOperation = $taxRate->taxType->operation->value ?? 'add';
                        $percentage = (float) $taxRate->percentage;
                        $taxAmount = $taxableBase * ($percentage / 100);

                        // Create document_line_tax
                        $eloquentLine->taxes()->create([
                            'tax_rate_id' => $taxRate->id,
                            'name' => $taxRate->name,
                            'percentage' => $percentage,
                            'tax_operation' => $taxOperation,
                            'base_amount' => $taxableBase,
                            'tax_amount' => $taxAmount,
                        ]);

                        // Accumulate for line total
                        if ($taxOperation === 'add') {
                            $lineTaxAmount += $taxAmount;
                        } else {
                            $lineTaxAmount -= $taxAmount;
                        }

                        // Accumulate for document tax summary
                        $key = $taxRate->id;
                        if (!isset($taxSummaryAccumulator[$key])) {
                            $taxSummaryAccumulator[$key] = [
                                'tax_rate_id' => $taxRate->id,
                                'name' => $taxRate->name,
                                'rate' => $percentage,
                                'tax_operation' => $taxOperation,
                                'base_amount' => 0,
                                'tax_amount' => 0,
                            ];
                        }
                        $taxSummaryAccumulator[$key]['base_amount'] += $taxableBase;
                        $taxSummaryAccumulator[$key]['tax_amount'] += $taxAmount;
                    }
                }

                // Update line with calculated tax and total
                $eloquentLine->update([
                    'tax_amount' => abs($lineTaxAmount),
                    'line_total' => $taxableBase + $lineTaxAmount,
                ]);

                $documentSubtotal += $taxableBase;
                $documentTaxTotal += $lineTaxAmount;
                $documentDiscountTotal += $discountAmount;
            }

            // 6. Create document_tax_summaries
            foreach ($taxSummaryAccumulator as $summary) {
                $eloquentDocument->taxSummaries()->create([
                    'tax_rate_id' => $summary['tax_rate_id'],
                    'name' => $summary['name'],
                    'rate' => $summary['rate'],
                    'tax_operation' => $summary['tax_operation'],
                    'base_amount' => $summary['base_amount'],
                    'tax_amount' => $summary['tax_amount'],
                ]);
            }

            // 7. Update document totals
            $eloquentDocument->update([
                'subtotal' => $documentSubtotal,
                'discount_total' => $documentDiscountTotal,
                'tax_total' => $documentTaxTotal,
                'total' => $documentSubtotal + $documentTaxTotal,
            ]);

            // 8. Reload with all relations and return domain entity
            $eloquentDocument->load(['lines.taxes', 'taxSummaries', 'partner', 'documentType']);

            return DocumentMapper::toDomain($eloquentDocument);
        });
    }
}

