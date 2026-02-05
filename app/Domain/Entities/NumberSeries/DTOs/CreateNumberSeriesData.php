<?php
declare(strict_types=1);
namespace App\Domain\Entities\NumberSeries\DTOs;

final readonly class CreateNumberSeriesData
{
    public function __construct(
        public int $companyId,
        public int $documentTypeId,
        public string $serie,
        public int $year,
        public int $currentNumber = 0,
        public ?string $terms = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            documentTypeId: $data['document_type_id'],
            serie: $data['serie'],
            year: $data['year'],
            currentNumber: $data['current_number'] ?? 0,
            terms: $data['terms'] ?? null,
        );
    }

    public function toArray(): array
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
}
