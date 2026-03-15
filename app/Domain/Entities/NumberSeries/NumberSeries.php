<?php

declare(strict_types=1);

namespace App\Domain\Entities\NumberSeries;

use App\Domain\Entities\DocumentTypes\DocumentType;
use App\Domain\Entities\NumberSeries\DTOs\CreateNumberSeriesData;
use App\Domain\Entities\NumberSeries\DTOs\UpdateNumberSeriesData;
use App\Models\NumberSeries as EloquentNumberSeries;

final class NumberSeries
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly int $documentTypeId,
        private readonly string $serie,
        private readonly int $year,
        private readonly int $currentNumber,
        private readonly ?string $terms,
        private readonly ?DocumentType $documentType = null
    ) {
        $this->validate();
    }

    public static function create(CreateNumberSeriesData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            documentTypeId: $data->documentTypeId,
            serie: $data->serie,
            year: $data->year,
            currentNumber: $data->currentNumber,
            terms: $data->terms
        );
    }

    public function updateFrom(UpdateNumberSeriesData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            documentTypeId: $data->documentTypeId ?? $this->documentTypeId,
            serie: $data->serie ?? $this->serie,
            year: $data->year ?? $this->year,
            currentNumber: $data->currentNumber ?? $this->currentNumber,
            terms: $data->terms ?? $this->terms
        );
    }

    public static function fromPrimitives(EloquentNumberSeries $numberSeries, ?DocumentType $documentType = null): self
    {
        return new self(
            id: $numberSeries->id,
            companyId: $numberSeries->company_id,
            documentTypeId: $numberSeries->document_type_id,
            serie: $numberSeries->serie,
            year: (int) $numberSeries->year,
            currentNumber: (int) $numberSeries->current_number,
            terms: $numberSeries->terms,
            documentType: $documentType
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'document_type_id' => $this->documentTypeId,
            'serie' => $this->serie,
            'year' => $this->year,
            'current_number' => $this->currentNumber,
            'terms' => $this->terms,
        ];
    }

    public function toEntity(): EloquentNumberSeries
    {
        return EloquentNumberSeries::fromPrimitives($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getDocumentTypeId(): int
    {
        return $this->documentTypeId;
    }

    public function getSerie(): string
    {
        return $this->serie;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function getCurrentNumber(): int
    {
        return $this->currentNumber;
    }

    public function getTerms(): ?string
    {
        return $this->terms;
    }

    public function getDocumentType(): ?DocumentType
    {
        return $this->documentType;
    }

    private function validate()
    {
        if (empty($this->serie)) {
            throw new \InvalidArgumentException('Serie is required');
        }

        if ($this->year < 1900 || $this->year > 2100) {
            throw new \InvalidArgumentException('Year must be between 1900 and 2100');
        }

        if ($this->currentNumber < 0) {
            throw new \InvalidArgumentException('Current number cannot be negative');
        }
    }
}
