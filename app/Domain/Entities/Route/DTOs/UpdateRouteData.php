<?php

declare(strict_types=1);

namespace App\Domain\Entities\Route\DTOs;

final readonly class UpdateRouteData
{
    public function __construct(
        public ?int $employeeId,
        public ?string $notes,
        public int $updatedBy
    ) {}

    /**
     * Create DTO from an array.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            employeeId: isset($data['employee_id']) ? (int) $data['employee_id'] : null,
            notes: $data['notes'] ?? null,
            updatedBy: (int) $data['updated_by']
        );
    }

    /**
     * Convert DTO to array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'employee_id' => $this->employeeId,
            'notes' => $this->notes,
            'updated_by' => $this->updatedBy,
        ];
    }
}
