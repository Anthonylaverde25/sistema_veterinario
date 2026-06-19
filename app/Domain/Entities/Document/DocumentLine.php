<?php

namespace App\Domain\Entities\Document;

use Illuminate\Support\Collection;

class DocumentLine
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $document_id,
        private readonly ?int $item_id,
        private readonly string $name,
        private readonly ?string $description,
        private readonly float $quantity,
        private readonly float $unit_price,
        private readonly float $discount_percent,
        private readonly float $discount_amount,
        private readonly float $line_subtotal,
        private readonly float $tax_amount,
        private readonly float $line_total,
        private readonly Collection $taxes,
        private readonly float $processed_quantity = 0,
        private readonly ?int $source_line_id = null,
        private readonly ?int $source_document_id = null,
        private readonly ?string $source_document_number = null,
        private readonly ?int $store_id = null,
        private readonly array $item_snapshots = [],
        private readonly ?int $batch_id = null,
        private readonly ?array $meta = null
    ) {}

    public static function fromPrimitives(array $data, ?Collection $taxes = null): self
    {
        return new self(
            id: $data['id'] ?? null,
            document_id: $data['document_id'],
            item_id: $data['item_id'] ?? null,
            name: $data['name'],
            description: $data['description'] ?? null,
            quantity: (float) $data['quantity'],
            unit_price: (float) $data['unit_price'],
            discount_percent: (float) ($data['discount_percent'] ?? 0),
            discount_amount: (float) ($data['discount_amount'] ?? 0),
            line_subtotal: (float) $data['line_subtotal'],
            tax_amount: (float) $data['tax_amount'],
            line_total: (float) $data['line_total'],
            taxes: $taxes ?? new Collection,
            processed_quantity: (float) ($data['processed_quantity'] ?? 0),
            source_line_id: isset($data['source_line_id']) ? (int) $data['source_line_id'] : null,
            source_document_id: isset($data['source_document_id']) ? (int) $data['source_document_id'] : null,
            source_document_number: $data['source_document_number'] ?? null,
            store_id: isset($data['store_id']) ? (int) $data['store_id'] : null,
            item_snapshots: $data['item_snapshots'] ?? [],
            batch_id: isset($data['batch_id']) ? (int) $data['batch_id'] : null,
            meta: $data['meta'] ?? null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'document_id' => $this->document_id,
            'item_id' => $this->item_id,
            'name' => $this->name,
            'description' => $this->description,
            'quantity' => $this->quantity,
            'processed_quantity' => $this->processed_quantity,
            'unit_price' => $this->unit_price,
            'discount_percent' => $this->discount_percent,
            'discount_amount' => $this->discount_amount,
            'line_subtotal' => $this->line_subtotal,
            'tax_amount' => $this->tax_amount,
            'line_total' => $this->line_total,
            'source_line_id' => $this->source_line_id,
            'source_document_id' => $this->source_document_id,
            'source_document_number' => $this->source_document_number,
            'store_id' => $this->store_id,
            'item_snapshots' => $this->item_snapshots,
            'batch_id' => $this->batch_id,
            'meta' => $this->meta,
            // Virtual Fields for API / UI
            'tax_base' => $this->line_subtotal,
            'tax_labels' => $this->getTaxLabels(),
            'item_code' => $this->item_snapshots['item_code'] ?? null,
            'unit_name' => $this->item_snapshots['unit_name'] ?? null,
            'unit_short_name' => $this->item_snapshots['unit_short_name'] ?? null,
            'category_name' => $this->item_snapshots['category_name'] ?? null,
        ];
    }

    public function getStoreId(): ?int
    {
        return $this->store_id;
    }

    public function getTaxLabels(): string
    {
        return $this->taxes->map(fn ($tax) => $tax->getName())->implode(', ');
    }

    public function getProcessedQuantity(): float
    {
        return $this->processed_quantity;
    }

    public function getPendingQuantity(): float
    {
        return max(0, $this->quantity - $this->processed_quantity);
    }

    public function getSourceLineId(): ?int
    {
        return $this->source_line_id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDocumentId(): int
    {
        return $this->document_id;
    }

    public function getItemId(): ?int
    {
        return $this->item_id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getQuantity(): float
    {
        return $this->quantity;
    }

    public function getUnitPrice(): float
    {
        return $this->unit_price;
    }

    public function getDiscountPercent(): float
    {
        return $this->discount_percent;
    }

    public function getDiscountAmount(): float
    {
        return $this->calculateDiscountAmount();
    }

    public function getLineSubtotal(): float
    {
        return $this->calculateTaxableBase();
    }

    /**
     * Business Logic: Calculates the subtotal without discounts (Qty * Price)
     */
    public function calculateGrossSubtotal(): float
    {
        return round($this->quantity * $this->unit_price, 2);
    }

    /**
     * Business Logic: Calculates the discount amount based on percentage
     */
    public function calculateDiscountAmount(): float
    {
        return round($this->calculateGrossSubtotal() * ($this->discount_percent / 100), 2);
    }

    /**
     * Business Logic: Calculates the taxable base (Gross - Discount)
     */
    public function calculateTaxableBase(): float
    {
        return $this->calculateGrossSubtotal() - $this->calculateDiscountAmount();
    }

    /**
     * Business Logic: Calculates the accumulated tax amount from all associated taxes.
     */
    public function calculateTaxAmount(): float
    {
        $totalTax = 0;
        $base = $this->calculateTaxableBase();

        foreach ($this->taxes as $tax) {
            // Note: We use the tax rate ID to get the percentage from the tax entity
            $percentage = (float) $tax->getPercentage();
            $operation = $tax->getTaxOperation() ?? 'add';

            $amount = round($base * ($percentage / 100), 2);
            $totalTax += ($operation === 'add') ? $amount : -$amount;
        }

        return $totalTax;
    }

    /**
     * Business Logic: Calculates the final line total (Taxable Base + Taxes)
     */
    public function calculateLineTotal(): float
    {
        return $this->calculateTaxableBase() + $this->calculateTaxAmount();
    }

    /**
     * Business Logic: Returns a new instance with calculated taxes and totals.
     */
    public function recalculate(): self
    {
        $taxableBase = $this->calculateTaxableBase();

        $newTaxes = $this->taxes->map(function ($tax) use ($taxableBase) {
            $taxAmount = round($taxableBase * ($tax->getPercentage() / 100), 2);

            return $tax->withValues($taxableBase, $taxAmount);
        });

        return new self(
            id: $this->id,
            document_id: $this->document_id,
            item_id: $this->item_id,
            name: $this->name,
            description: $this->description,
            quantity: $this->quantity,
            unit_price: $this->unit_price,
            discount_percent: $this->discount_percent,
            discount_amount: $this->calculateDiscountAmount(),
            line_subtotal: $taxableBase,
            tax_amount: $this->calculateTaxAmount(),
            line_total: $this->calculateLineTotal(),
            taxes: $newTaxes,
            processed_quantity: $this->processed_quantity,
            source_line_id: $this->source_line_id,
            source_document_id: $this->source_document_id,
            source_document_number: $this->source_document_number,
            store_id: $this->store_id,
            item_snapshots: $this->item_snapshots,
            batch_id: $this->batch_id,
            meta: $this->meta
        );
    }

    public function getTaxAmount(): float
    {
        return $this->calculateTaxAmount();
    }

    public function getLineTotal(): float
    {
        return $this->calculateLineTotal();
    }

    public function getSourceDocumentId(): ?int
    {
        return $this->source_document_id;
    }

    public function getSourceDocumentNumber(): ?string
    {
        return $this->source_document_number;
    }

    public function getTaxes(): Collection
    {
        return $this->taxes;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getItemSnapshots(): array
    {
        return $this->item_snapshots;
    }

    public function getBatchId(): ?int
    {
        return $this->batch_id;
    }

    public function getMeta(): ?array
    {
        return $this->meta;
    }

    public function toArray(): array
    {
        return array_merge($this->toPrimitives(), [
            'taxes' => $this->taxes->map(fn ($t) => $t->toArray())->toArray(),
        ]);
    }
}
