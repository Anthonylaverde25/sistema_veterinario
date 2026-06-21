<?php

namespace App\Domain\Entities\Document;

class DocumentTaxSummary
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $document_id,
        private readonly int $tax_rate_id,
        private readonly string $name,
        private readonly float $rate,
        private readonly string $tax_operation,
        private readonly float $base_amount,
        private readonly float $tax_amount,
        private readonly ?string $tax_type_code = null
    ) {}

    public static function fromPrimitives(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            document_id: $data['document_id'],
            tax_rate_id: $data['tax_rate_id'],
            name: $data['name'],
            rate: (float) $data['rate'],
            tax_operation: $data['tax_operation'],
            base_amount: (float) $data['base_amount'],
            tax_amount: (float) $data['tax_amount'],
            tax_type_code: $data['tax_type_code'] ?? null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'document_id' => $this->document_id,
            'tax_rate_id' => $this->tax_rate_id,
            'name' => $this->name,
            'rate' => $this->rate,
            'tax_operation' => $this->tax_operation,
            'base_amount' => $this->base_amount,
            'tax_amount' => $this->tax_amount,
            'tax_type_code' => $this->tax_type_code,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDocumentId(): int
    {
        return $this->document_id;
    }

    public function getTaxRateId(): int
    {
        return $this->tax_rate_id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRate(): float
    {
        return $this->rate;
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

    public function getTaxTypeCode(): ?string
    {
        return $this->tax_type_code;
    }

    public function toArray(): array
    {
        return $this->toPrimitives();
    }
}
