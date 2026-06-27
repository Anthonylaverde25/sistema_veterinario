<?php

namespace App\Domain\Services\Document;

use App\Domain\Entities\Document\DocumentLine;
use App\Domain\Entities\Document\DocumentLineTax;
use App\Models\Item;
use App\Models\TaxRate;
use Illuminate\Support\Collection;

/**
 * Domain Service: Hydrates raw line data into Domain Entities.
 *
 * Purpose: Takes ID-based arrays from the UI/API and transforms them into
 * fully populated DocumentLine entities with prices, tax rates and snapshots.
 */
class DocumentLineHydrator
{
    /**
     * @param  array  $rawLines  Array of lines with item_id, quantity, etc.
     * @return Collection<DocumentLine>
     */
    public function hydrate(array $rawLines): Collection
    {
        $hydratedLines = new Collection;

        foreach ($rawLines as $lineData) {
            $itemId = $lineData['item_id'] ?? null;
            $taxIds = $lineData['tax_rates'] ?? $lineData['tax_ids'] ?? [];

            // 1. Fetch Item Snapshot data
            $itemSnapshots = [];
            $unitPrice = (float) ($lineData['unit_price'] ?? 0);

            if ($itemId) {
                $item = Item::with(['unit', 'category'])->find($itemId);
                if ($item) {
                    $itemSnapshots = [
                        'item_code' => $item->sku,
                        'item_name' => $item->name,
                        'unit_name' => $item->unit->name ?? null,
                        'unit_short_name' => $item->unit->code ?? null,
                        'category_name' => $item->category->name ?? null,
                    ];
                    // Use item price if not provided
                    if ($unitPrice <= 0) {
                        $unitPrice = (float) $item->sale_price;
                    }
                }
            }

            // 2. Hydrate Taxes
            $taxes = new Collection;
            if (! empty($taxIds)) {
                $taxRates = TaxRate::with('taxType')->whereIn('id', $taxIds)->get();
                foreach ($taxRates as $rate) {
                    $taxes->push(DocumentLineTax::fromPrimitives([
                        'document_line_id' => 0, // Pending assignment
                        'tax_rate_id' => $rate->id,
                        'name' => $rate->name,
                        'percentage' => (float) $rate->percentage,
                        'tax_operation' => $rate->taxType->operation->value ?? 'add',
                        'base_amount' => 0, // Calculated by the entity
                        'tax_amount' => 0,  // Calculated by the entity
                    ]));
                }
            }

            // 3. Create DocumentLine entity
            $hydratedLines->push(DocumentLine::fromPrimitives([
                'document_id' => 0,
                'item_id' => $itemId,
                'name' => $lineData['name'] ?? $itemSnapshots['item_name'] ?? 'Línea de documento',
                'description' => $lineData['description'] ?? null,
                'quantity' => (float) ($lineData['quantity'] ?? 1),
                'unit_price' => $unitPrice,
                'discount_percent' => (float) ($lineData['discount_percent'] ?? $lineData['discount_percentage'] ?? 0),
                'discount_amount' => 0, // Calculated by the entity
                'line_subtotal' => 0,  // Calculated by the entity
                'tax_amount' => 0,     // Calculated by the entity
                'line_total' => 0,     // Calculated by the entity
                'processed_quantity' => 0,
                'item_snapshots' => $itemSnapshots,
                'source_line_id' => $lineData['source_line_id'] ?? null,
                'source_document_id' => $lineData['source_document_id'] ?? null,
                'store_id' => $lineData['store_id'] ?? null,
                'batch_id' => $lineData['batch_id'] ?? null,
                'meta' => array_intersect_key($lineData, array_flip(['supplier_batch_number', 'manufactured_date', 'expiry_date', 'serial_numbers', 'serial_comments'])) ?: null,
            ], $taxes));
        }

        return $hydratedLines;
    }
}
