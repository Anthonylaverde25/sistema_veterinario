<?php

namespace App\Domain\Entities\Employee\DTOs;

class CreateEmployeeData
{
    public function __construct(
        public readonly int $company_id,
        public readonly ?int $department_id,
        public readonly ?int $job_position_id,
        public readonly string $first_name,
        public readonly ?string $last_name,
        public readonly string $document_type,
        public readonly string $document_number,
        public readonly ?string $birth_date = null,
        public readonly ?string $gender = null,
        public readonly ?string $hire_date = null,
        public readonly ?string $termination_date = null,
        public readonly string $status = 'active',
        public readonly array $addresses = [],
        public readonly array $contacts = [],
        public readonly array $bank_accounts = []
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            company_id: $data['company_id'] ?? null,
            department_id: $data['department_id'] ?? null,
            job_position_id: $data['job_position_id'] ?? null,
            first_name: $data['first_name'],
            last_name: $data['last_name'] ?? null,
            document_type: $data['document_type'],
            document_number: $data['document_number'],
            birth_date: $data['birth_date'] ?? null,
            gender: $data['gender'] ?? null,
            hire_date: $data['hire_date'] ?? date('Y-m-d'),
            termination_date: $data['termination_date'] ?? null,
            status: $data['status'] ?? 'active',
            addresses: $data['address'] ?? $data['addresses'] ?? [],
            contacts: $data['contact'] ?? $data['contacts'] ?? [],
            bank_accounts: $data['bank_accounts'] ?? []
        );
    }
}
