<?php
declare(strict_types=1);
namespace App\Domain\Entities\Companies;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\Contacts\Contact;
use App\Domain\Entities\Companies\DTOs\{CreateCompanyData, UpdateCompanyData};
use App\Models\Company as EloquentCompany;

final class Company
{
    /**
     * @param Address[] $addresses
     * @param Contact[] $contacts
     */
    private function __construct(
        private readonly int|null $id,
        private readonly string $name,
        private readonly string $cif,
        private readonly array $addresses = [],
        private readonly array $contacts = [],
    ) {
    }

    /**
     * Create a new Company entity
     * @param CreateCompanyData $data
     * @return Company
     */
    public static function create(CreateCompanyData $data): self
    {
        return new self(
            id: null,
            name: $data->name,
            cif: $data->cif,
            addresses: $data->addresses,
            contacts: $data->contacts,
        );
    }

    /**
     * Update an existing Company entity
     * @param int $id
     * @param UpdateCompanyData $data
     * @return Company
     */
    public static function update(int $id, UpdateCompanyData $data): self
    {
        return new self(
            id: $id,
            name: $data->name,
            cif: $data->cif,
            addresses: [],
            contacts: [],
        );
    }

    /**
     * Convert Eloquent model to domain entity
     * @param EloquentCompany $company
     * @return Company
     */
    public static function fromPrimitives(EloquentCompany $company): self
    {
        return new self(
            id: $company->id,
            name: $company->name,
            cif: $company->cif,
            addresses: [],
            contacts: [],
        );
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCif(): string
    {
        return $this->cif;
    }

    /**
     * @return Address[]
     */
    public function getAddresses(): array
    {
        return $this->addresses;
    }

    /**
     * @return Contact[]
     */
    public function getContacts(): array
    {
        return $this->contacts;
    }
}
