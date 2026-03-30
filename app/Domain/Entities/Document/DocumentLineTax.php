<?php

namespace App\Domain\Entities\Document;

class DocumentLineTax
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $document_line_id,
        private readonly int $tax_rate_id,
        private readonly string $name,
        private readonly float $percentage,
        private readonly string $tax_operation,
        private readonly float $base_amount,
        private readonly float $tax_amount
    ) {}

    public static function fromPrimitives(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            document_line_id: $data['document_line_id'],
            tax_rate_id: $data['tax_rate_id'],
            name: $data['name'],
            percentage: (float) $data['percentage'],
            tax_operation: $data['tax_operation'],
            base_amount: (float) $data['base_amount'],
            tax_amount: (float) $data['tax_amount']
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'document_line_id' => $this->document_line_id,
            'tax_rate_id' => $this->tax_rate_id,
            'name' => $this->name,
            'percentage' => $this->percentage,
            'tax_operation' => $this->tax_operation,
            'base_amount' => $this->base_amount,
            'tax_amount' => $this->tax_amount,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDocumentLineId(): int
    {
        return $this->document_line_id;
    }

    public function getTaxRateId(): int
    {
        return $this->tax_rate_id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPercentage(): float
    {
        return $this->percentage;
    }

    public function getTaxOperation(): string
    {
        return $this->tax_operation;
    }

    public function getBaseAmount(): float
    {
        return $this->base_amount;
    }

    public function getTaxAmount(): float
    {
        return $this->tax_amount;
    }

    public function toArray(): array
    {
        return $this->toPrimitives();
    }

    /**
     * Business Logic: Returns a new instance with calculated base and tax amounts.
     */
    public function withValues(float $baseAmount, float $taxAmount): self
    {
        return new self(
            id: $this->id,
            document_line_id: $this->document_line_id,
            tax_rate_id: $this->tax_rate_id,
            name: $this->name,
            percentage: $this->percentage,
            tax_operation: $this->tax_operation,
            base_amount: round($baseAmount, 2),
            tax_amount: round($taxAmount, 2)
        );
    }
}
