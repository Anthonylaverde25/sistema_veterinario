<?php

namespace App\Infrastructure\Persistence\Services;

use App\Domain\Entities\Document\Document;
use App\Models\Document as EloquentDocument;
use App\Models\Item;
use App\Models\TaxRate;

class DocumentLineProcessor
{
    /**
     * Persists already-calculated lines and tax summaries from the Domain Entity
     * into the database. Totals are already in the Eloquent model at this point.
     */
    public function persistLines(EloquentDocument $eloquentDocument, Document $entity): void
    {
        $position = 1;

        // Persist Lines
        foreach ($entity->getLines() as $line) {
            $eloquentLine = $eloquentDocument->lines()->create([
                'item_id' => $line->getItemId() ?? null,
                'batch_id' => $line->getBatchId() ?? null,
                'item_snapshots' => $line->getItemSnapshots(),
                'position' => $position++,
                'name' => $line->getName(),
                'description' => $line->getDescription(),
                'quantity' => $line->getQuantity(),
                'unit_price' => $line->getUnitPrice(),
                'discount_percent' => $line->getDiscountPercent(),
                'discount_amount' => $line->getDiscountAmount(),
                'line_subtotal' => $line->getLineSubtotal(),
                'tax_amount' => $line->getTaxAmount(),
                'line_total' => $line->getLineTotal(),
                'source_line_id' => $line->getSourceLineId() ?? null,
                'source_document_id' => $line->getSourceDocumentId() ?? null,
                'store_id' => $line->getStoreId(),
                'meta' => $line->getMeta() ?? null,
            ]);

            // Persist Line Taxes
            foreach ($line->getTaxes() as $tax) {
                $eloquentLine->taxes()->create([
                    'tax_rate_id' => $tax->getTaxRateId(),
                    'name' => $tax->getName(),
                    'percentage' => $tax->getPercentage(),
                    'tax_operation' => $tax->getTaxOperation(),
                    'base_amount' => $tax->getBaseAmount(),
                    'tax_amount' => $tax->getTaxAmount(),
                ]);
            }
        }

        // Persist Tax Summaries
        foreach ($entity->getTaxSummaries() as $summary) {
            $eloquentDocument->taxSummaries()->create([
                'tax_rate_id' => $summary->getTaxRateId(),
                'name' => $summary->getName(),
                'rate' => $summary->getRate(),
                'tax_operation' => $summary->getTaxOperation(),
                'base_amount' => $summary->getBaseAmount(),
                'tax_amount' => $summary->getTaxAmount(),
            ]);
        }
    }

    /**
     * Process raw lines (Legacy support for update method until refactored)
     */
    public function processLines(EloquentDocument $eloquentDocument, array $rawLines): void
    {
        $documentSubtotal = 0;
        $documentTaxTotal = 0;
        $documentDiscountTotal = 0;
        $taxSummaryAccumulator = [];

        $position = 1;

        foreach ($rawLines as $lineData) {
            [$eloquentLine, $lineCalculations] = $this->createLine($eloquentDocument, $lineData, $position++);
            [$lineTaxAmount, $lineTaxSummaries] = $this->createLineTaxes($eloquentLine, $lineData, $lineCalculations['taxable_base']);

            // Update line totals
            $eloquentLine->update([
                'tax_amount' => abs($lineTaxAmount),
                'line_total' => $lineCalculations['taxable_base'] + $lineTaxAmount,
            ]);

            // Accumulate document totals
            $documentSubtotal += $lineCalculations['taxable_base'];
            $documentTaxTotal += $lineTaxAmount;
            $documentDiscountTotal += $lineCalculations['discount_amount'];

            // Merge tax summaries
            foreach ($lineTaxSummaries as $key => $summary) {
                if (! isset($taxSummaryAccumulator[$key])) {
                    $taxSummaryAccumulator[$key] = $summary;
                } else {
                    $taxSummaryAccumulator[$key]['base_amount'] += $summary['base_amount'];
                    $taxSummaryAccumulator[$key]['tax_amount'] += $summary['tax_amount'];
                }
            }
        }

        // Create tax summaries
        foreach ($taxSummaryAccumulator as $summary) {
            $eloquentDocument->taxSummaries()->create($summary);
        }

        // Update document totals
        $eloquentDocument->update([
            'subtotal' => $documentSubtotal,
            'discount_total' => $documentDiscountTotal,
            'tax_total' => $documentTaxTotal,
            'total' => $documentSubtotal + $documentTaxTotal,
        ]);
    }

    /**
     * Remove all existing lines, taxes, and summaries before reprocessing.
     */
    public function clearExistingLines(EloquentDocument $eloquentDocument): void
    {
        foreach ($eloquentDocument->lines as $existingLine) {
            $existingLine->taxes()->delete();
        }
        $eloquentDocument->lines()->delete();
        $eloquentDocument->taxSummaries()->delete();
    }

    /**
     * Create a single document line and return it with calculated values.
     */
    private function createLine(EloquentDocument $eloquentDocument, array $lineData, int $position): array
    {
        $quantity = (float) $lineData['quantity'];
        $unitPrice = (float) $lineData['unit_price'];
        $discountPercentage = (float) ($lineData['discount_percent'] ?? $lineData['discount_percentage'] ?? 0);

        $lineSubtotal = $quantity * $unitPrice;
        $discountAmount = $lineSubtotal * ($discountPercentage / 100);
        $taxableBase = $lineSubtotal - $discountAmount;

        // Capture Item Snapshot
        $itemSnapshots = [];
        if (isset($lineData['item_id'])) {
            $item = Item::with(['unit', 'category'])->find($lineData['item_id']);
            if ($item) {
                $itemSnapshots = [
                    'item_code' => $item->sku,
                    'item_name' => $item->name,
                    'unit_name' => $item->unit->name ?? null,
                    'unit_short_name' => $item->unit->code ?? null,
                    'category_name' => $item->category->name ?? null,
                ];
            }
        }

        $eloquentLine = $eloquentDocument->lines()->create([
            'item_id' => $lineData['item_id'] ?? null,
            'batch_id' => $lineData['batch_id'] ?? null,
            'item_snapshots' => $itemSnapshots,
            'position' => $position,
            'name' => $lineData['name'],
            'description' => $lineData['description'] ?? null,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'discount_percent' => $discountPercentage,
            'discount_amount' => $discountAmount,
            'line_subtotal' => $taxableBase,
            'tax_amount' => 0,
            'line_total' => $taxableBase,
            'source_document_id' => $lineData['source_document_id'] ?? null,
            'store_id' => $lineData['store_id'] ?? null,
            'meta' => array_intersect_key($lineData, array_flip(['supplier_batch_number', 'manufactured_date', 'expiry_date', 'serial_numbers', 'serial_comments'])) ?: null,
        ]);

        return [
            $eloquentLine,
            [
                'taxable_base' => $taxableBase,
                'discount_amount' => $discountAmount,
            ],
        ];
    }

    /**
     * Create taxes for a line and return the accumulated tax amount + summaries.
     */
    private function createLineTaxes($eloquentLine, array $lineData, float $taxableBase): array
    {
        $lineTaxAmount = 0;
        $taxSummaries = [];
        $taxRateIds = $lineData['tax_rates'] ?? [];

        if (empty($taxRateIds)) {
            return [0, []];
        }

        $taxRates = TaxRate::with('taxType')->whereIn('id', $taxRateIds)->get();

        foreach ($taxRates as $taxRate) {
            $taxOperation = $taxRate->taxType->operation->value ?? 'add';
            $percentage = (float) $taxRate->percentage;
            $taxAmount = $taxableBase * ($percentage / 100);

            $eloquentLine->taxes()->create([
                'tax_rate_id' => $taxRate->id,
                'name' => $taxRate->name,
                'percentage' => $percentage,
                'tax_operation' => $taxOperation,
                'base_amount' => $taxableBase,
                'tax_amount' => $taxAmount,
            ]);

            $lineTaxAmount += ($taxOperation === 'add') ? $taxAmount : -$taxAmount;

            $taxSummaries[$taxRate->id] = [
                'tax_rate_id' => $taxRate->id,
                'name' => $taxRate->name,
                'rate' => $percentage,
                'tax_operation' => $taxOperation,
                'base_amount' => $taxableBase,
                'tax_amount' => $taxAmount,
            ];
        }

        return [$lineTaxAmount, $taxSummaries];
    }
}
