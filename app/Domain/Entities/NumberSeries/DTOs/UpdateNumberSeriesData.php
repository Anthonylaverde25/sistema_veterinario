<?php
declare(strict_types=1);
namespace App\Domain\Entities\NumberSeries\DTOs;

final readonly class UpdateNumberSeriesData
{
    public function __construct(
        public ?int $documentTypeId = null,
        public ?string $serie = null,
        public ?int $year = null,
        public ?int $currentNumber = null,
        public ?string $terms = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            documentTypeId: $data['document_type_id'] ?? null,
            serie: $data['serie'] ?? null,
            year: $data['year'] ?? null,
            currentNumber: $data['current_number'] ?? null,
            terms: $data['terms'] ?? null,
        );
    }

    public function toArray(): array
    {
        $result = [];

        if ($this->documentTypeId !== null) {
            $result['document_type_id'] = $this->documentTypeId;
        }
        if ($this->serie !== null) {
            $result['serie'] = $this->serie;
        }
        if ($this->year !== null) {
            $result['year'] = $this->year;
        }
        if ($this->currentNumber !== null) {
            $result['current_number'] = $this->currentNumber;
        }
        if ($this->terms !== null) {
            $result['terms'] = $this->terms;
        }

        return $result;
    }
}
