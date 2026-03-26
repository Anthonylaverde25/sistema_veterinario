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
        private readonly array $item_snapshots = []
    ) {}

    public static function fromPrimitives(array $data, ?Collection $taxes = null): self
    {
        return new self(
            id: $data['id'] ?? null,
            document_id: $data['document_id'],
            item_id: $data['item_id'] ?? null,
            name: $data['name'],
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
            item_snapshots: $data['item_snapshots'] ?? []
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'document_id' => $this->document_id,
            'item_id' => $this->item_id,
            'name' => $this->name,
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
            'item_snapshots' => $this->item_snapshots,
            // Virtual Fields for API / UI
            'tax_base' => $this->line_subtotal,
            'tax_labels' => $this->getTaxLabels(),
            'item_code' => $this->item_snapshots['item_code'] ?? null,
            'unit_name' => $this->item_snapshots['unit_name'] ?? null,
            'unit_short_name' => $this->item_snapshots['unit_short_name'] ?? null,
            'category_name' => $this->item_snapshots['category_name'] ?? null,
        ];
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
        return $this->discount_amount;
    }

    public function getLineSubtotal(): float
    {
        return $this->line_subtotal;
    }

    public function getTaxAmount(): float
    {
        return $this->tax_amount;
    }

    public function getLineTotal(): float
    {
        return $this->line_total;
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

    public function getItemSnapshots(): array
    {
        return $this->item_snapshots;
    }

    public function toArray(): array
    {
        return array_merge($this->toPrimitives(), [
            'taxes' => $this->taxes->map(fn ($t) => $t->toArray())->toArray(),
        ]);
    }
}
