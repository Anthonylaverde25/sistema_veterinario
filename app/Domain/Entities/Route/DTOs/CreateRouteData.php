<?php

declare(strict_types=1);

namespace App\Domain\Entities\Route\DTOs;

final readonly class CreateRouteData
{
    /**
     * @param  array<int, int>  $documentIds
     */
    public function __construct(
        public int $companyId,
        public int $employeeId,
        public ?string $notes,
        public array $documentIds,
        public ?string $code = null,
        public ?int $createdBy = null,
        public ?string $status = null
    ) {}

    /**
     * Create DTO from an array.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            companyId: (int) $data['company_id'],
            employeeId: (int) $data['employee_id'],
            notes: $data['notes'] ?? null,
            documentIds: $data['document_ids'] ?? [],
            code: $data['code'] ?? null,
            createdBy: isset($data['created_by']) ? (int) $data['created_by'] : null,
            status: $data['status'] ?? null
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
            'company_id' => $this->companyId,
            'employee_id' => $this->employeeId,
            'notes' => $this->notes,
            'document_ids' => $this->documentIds,
            'code' => $this->code,
            'created_by' => $this->createdBy,
            'status' => $this->status,
        ];
    }
}
