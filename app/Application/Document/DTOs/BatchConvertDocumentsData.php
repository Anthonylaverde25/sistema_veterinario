<?php
declare(strict_types=1);

namespace App\Application\Document\DTOs;

class BatchConvertDocumentsData
{
    public function __construct(
        public readonly array $source_ids,
        public readonly int $created_by,
        public readonly ?int $number_series_id = null,
        public readonly string $status_key = 'issued',
    ) {
    }

    public static function fromRequest(array $data, int $userId): self
    {
        return new self(
            source_ids: $data['source_ids'] ?? [],
            created_by: $userId,
            number_series_id: $data['number_series_id'] ?? null,
            status_key: $data['status_key'] ?? 'issued',
        );
    }
}
