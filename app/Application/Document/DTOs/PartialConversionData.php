<?php

namespace App\Application\Document\DTOs;

class PartialConversionData
{
    /**
     * @param  int  $source_id  ID del documento origen
     * @param  int  $created_by  ID del usuario
     * @param  int|null  $number_series_id  Serie para el nuevo documento
     * @param  string  $status_key  Estado del nuevo documento
     * @param  array  $lines  Array de ['source_line_id' => int, 'quantity' => float]
     * @param  array|null  $partner_data  Datos de formalización del partner
     * @param  int|null  $partner_id  ID de un partner existente (opcional)
     */
    public function __construct(
        public readonly int $source_id,
        public readonly int $created_by,
        public readonly ?int $number_series_id = null,
        public readonly string $status_key = 'draft',
        public readonly array $lines = [],
        public readonly ?array $partner_data = null,
        public readonly ?int $partner_id = null
    ) {}

    public static function fromRequest(array $data, int $id, int $userId): self
    {
        return new self(
            source_id: $id,
            created_by: $userId,
            number_series_id: $data['number_series_id'] ?? null,
            status_key: $data['status_key'] ?? 'draft',
            lines: $data['lines'] ?? [],
            partner_data: $data['partner_data'] ?? null,
            partner_id: $data['partner_id'] ?? null
        );
    }
}
