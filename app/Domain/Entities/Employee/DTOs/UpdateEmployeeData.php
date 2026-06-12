<?php

namespace App\Domain\Entities\Employee\DTOs;

class UpdateEmployeeData
{
    public function __construct(
        public readonly ?int $company_id = null,
        public readonly ?int $department_id = null,
        public readonly ?int $job_position_id = null,
        public readonly ?string $first_name = null,
        public readonly ?string $last_name = null,
        public readonly ?string $document_type = null,
        public readonly ?string $document_number = null,
        public readonly ?string $birth_date = null,
        public readonly ?string $gender = null,
        public readonly ?string $hire_date = null,
        public readonly ?string $termination_date = null,
        public readonly ?string $status = null,
        public readonly ?array $addresses = null,
        public readonly ?array $contacts = null,
        public readonly ?array $bank_accounts = null
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            company_id: $data['company_id'] ?? null,
            department_id: array_key_exists('department_id', $data) ? $data['department_id'] : null,
            job_position_id: array_key_exists('job_position_id', $data) ? $data['job_position_id'] : null,
            first_name: $data['first_name'] ?? null,
            last_name: $data['last_name'] ?? null,
            document_type: $data['document_type'] ?? null,
            document_number: $data['document_number'] ?? null,
            birth_date: $data['birth_date'] ?? null,
            gender: $data['gender'] ?? null,
            hire_date: $data['hire_date'] ?? null,
            termination_date: $data['termination_date'] ?? null,
            status: $data['status'] ?? null,
            addresses: $data['address'] ?? $data['addresses'] ?? null,
            contacts: $data['contact'] ?? $data['contacts'] ?? null,
            bank_accounts: $data['bank_accounts'] ?? null
        );
    }
}
