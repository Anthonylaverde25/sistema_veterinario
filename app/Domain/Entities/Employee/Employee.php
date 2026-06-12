<?php

namespace App\Domain\Entities\Employee;

use App\Domain\Entities\Employee\DTOs\CreateEmployeeData;
use App\Domain\Entities\Employee\DTOs\UpdateEmployeeData;
use Illuminate\Database\Eloquent\Collection;

class Employee
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $company_id,
        private readonly ?int $department_id,
        private readonly ?int $job_position_id,
        private readonly string $first_name,
        private readonly string $last_name,
        private readonly string $document_type,
        private readonly string $document_number,
        private readonly ?\DateTime $birth_date,
        private readonly ?string $gender,
        private readonly \DateTime $hire_date,
        private readonly ?\DateTime $termination_date,
        private readonly string $status,
        private readonly Collection $addresses,
        private readonly Collection $contacts,
        private readonly Collection $bank_accounts,
        private readonly ?array $rawAddresses = null,
        private readonly ?array $rawContacts = null,
        private readonly ?array $rawBankAccounts = null,
        private readonly ?array $job_position = null,
        private readonly ?\DateTime $created_at = null,
        private readonly ?\DateTime $updated_at = null
    ) {
        $this->validate();
    }

    public static function create(CreateEmployeeData $data): self
    {
        return new self(
            id: null,
            company_id: $data->company_id,
            department_id: $data->department_id,
            job_position_id: $data->job_position_id,
            first_name: $data->first_name,
            last_name: $data->last_name,
            document_type: $data->document_type,
            document_number: $data->document_number,
            birth_date: $data->birth_date ? new \DateTime($data->birth_date) : null,
            gender: $data->gender,
            hire_date: $data->hire_date ? new \DateTime($data->hire_date) : new \DateTime,
            termination_date: $data->termination_date ? new \DateTime($data->termination_date) : null,
            status: $data->status,
            addresses: new Collection,
            contacts: new Collection,
            bank_accounts: new Collection,
            rawAddresses: $data->addresses,
            rawContacts: $data->contacts,
            rawBankAccounts: $data->bank_accounts,
            job_position: null,
            created_at: new \DateTime,
            updated_at: new \DateTime
        );
    }

    public function updateFrom(UpdateEmployeeData $data): self
    {
        return new self(
            id: $this->id,
            company_id: $this->company_id,
            department_id: $data->department_id !== null ? $data->department_id : $this->department_id,
            job_position_id: $data->job_position_id !== null ? $data->job_position_id : $this->job_position_id,
            first_name: $data->first_name ?? $this->first_name,
            last_name: $data->last_name ?? $this->last_name,
            document_type: $data->document_type ?? $this->document_type,
            document_number: $data->document_number ?? $this->document_number,
            birth_date: $data->birth_date ? new \DateTime($data->birth_date) : $this->birth_date,
            gender: $data->gender ?? $this->gender,
            hire_date: $data->hire_date ? new \DateTime($data->hire_date) : $this->hire_date,
            termination_date: $data->termination_date ? new \DateTime($data->termination_date) : $this->termination_date,
            status: $data->status ?? $this->status,
            addresses: $this->addresses,
            contacts: $this->contacts,
            bank_accounts: $this->bank_accounts,
            rawAddresses: $data->addresses ?? null,
            rawContacts: $data->contacts ?? null,
            rawBankAccounts: $data->bank_accounts ?? null,
            job_position: $this->job_position,
            created_at: $this->created_at,
            updated_at: new \DateTime
        );
    }

    public static function fromPrimitives(
        ?int $id,
        int $company_id,
        ?int $department_id,
        ?int $job_position_id,
        string $first_name,
        string $last_name,
        string $document_type,
        string $document_number,
        ?string $birth_date,
        ?string $gender,
        string $hire_date,
        ?string $termination_date,
        string $status,
        $addresses = null,
        $contacts = null,
        $bank_accounts = null,
        $job_position = null,
        $created_at = null,
        $updated_at = null
    ): self {
        return new self(
            id: $id,
            company_id: $company_id,
            department_id: $department_id,
            job_position_id: $job_position_id,
            first_name: $first_name,
            last_name: $last_name,
            document_type: $document_type,
            document_number: $document_number,
            birth_date: $birth_date ? new \DateTime($birth_date) : null,
            gender: $gender,
            hire_date: new \DateTime($hire_date),
            termination_date: $termination_date ? new \DateTime($termination_date) : null,
            status: $status,
            addresses: $addresses ?? new Collection,
            contacts: $contacts ?? new Collection,
            bank_accounts: $bank_accounts ?? new Collection,
            rawAddresses: null,
            rawContacts: null,
            rawBankAccounts: null,
            job_position: $job_position,
            created_at: $created_at ? new \DateTime($created_at) : null,
            updated_at: $updated_at ? new \DateTime($updated_at) : null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->company_id,
            'department_id' => $this->department_id,
            'job_position_id' => $this->job_position_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'document_type' => $this->document_type,
            'document_number' => $this->document_number,
            'birth_date' => $this->birth_date?->format('Y-m-d'),
            'gender' => $this->gender,
            'hire_date' => $this->hire_date->format('Y-m-d'),
            'termination_date' => $this->termination_date?->format('Y-m-d'),
            'status' => $this->status,
        ];
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function getDepartmentId(): ?int
    {
        return $this->department_id;
    }

    public function getJobPositionId(): ?int
    {
        return $this->job_position_id;
    }

    public function getJobPosition(): ?array
    {
        return $this->job_position;
    }

    public function getFirstName(): string
    {
        return $this->first_name;
    }

    public function getLastName(): string
    {
        return $this->last_name;
    }

    public function getFullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getDocumentType(): string
    {
        return $this->document_type;
    }

    public function getDocumentNumber(): string
    {
        return $this->document_number;
    }

    public function getBirthDate(): ?string
    {
        return $this->birth_date?->format('Y-m-d');
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function getHireDate(): string
    {
        return $this->hire_date->format('Y-m-d');
    }

    public function getTerminationDate(): ?string
    {
        return $this->termination_date?->format('Y-m-d');
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getAddresses(): Collection
    {
        return $this->addresses;
    }

    public function getContacts(): Collection
    {
        return $this->contacts;
    }

    public function getBankAccounts(): Collection
    {
        return $this->bank_accounts;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at?->format('Y-m-d H:i:s');
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at?->format('Y-m-d H:i:s');
    }

    public function getRawAddresses(): ?array
    {
        return $this->rawAddresses;
    }

    public function getRawContacts(): ?array
    {
        return $this->rawContacts;
    }

    public function getRawBankAccounts(): ?array
    {
        return $this->rawBankAccounts;
    }

    private function validate(): void
    {
        if (empty($this->first_name)) {
            throw new \InvalidArgumentException('First name is required');
        }
        if (empty($this->last_name)) {
            throw new \InvalidArgumentException('Last name is required');
        }
        if (empty($this->document_type)) {
            throw new \InvalidArgumentException('Document type is required');
        }
        if (empty($this->document_number)) {
            throw new \InvalidArgumentException('Document number is required');
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'department_id' => $this->department_id,
            'job_position_id' => $this->job_position_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'document_type' => $this->document_type,
            'document_number' => $this->document_number,
            'birth_date' => $this->getBirthDate(),
            'gender' => $this->gender,
            'hire_date' => $this->getHireDate(),
            'termination_date' => $this->getTerminationDate(),
            'status' => $this->status,
            'addresses' => $this->addresses->toArray(),
            'contacts' => $this->contacts->toArray(),
            'bank_accounts' => $this->bank_accounts->toArray(),
            'job_position' => $this->job_position,
            'created_at' => $this->getCreatedAt(),
            'updated_at' => $this->getUpdatedAt(),
        ];
    }
}
