<?php

namespace App\Domain\Entities\Partner;

use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Models\PartnerRole;
use Illuminate\Database\Eloquent\Collection;

class Partner
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $company_id,
        private readonly string $name,
        private readonly ?string $comercial_name,
        private readonly ?string $vat_number,
        private readonly ?string $cif,
        private readonly ?int $payment_method_id,
        private readonly Collection $roles,
        private readonly Collection $addresses,
        private readonly Collection $contacts
    ) {
        $this->validate();
    }

    public static function create(CreatePartnerData $data): self
    {
        return new self(
            id: null,
            company_id: $data->company_id,
            name: $data->name,
            comercial_name: $data->comercial_name,
            vat_number: $data->vat_number,
            cif: $data->cif,
            payment_method_id: $data->payment_method_id,
            roles: new Collection(),
            addresses: new Collection(),
            contacts: new Collection()
        );
    }

    public function updateFrom(UpdatePartnerData $data): self
    {
        return new self(
            id: $this->id,
            company_id: $this->company_id,
            name: $data->name ?? $this->name,
            comercial_name: $data->comercial_name ?? $this->comercial_name,
            vat_number: $data->vat_number ?? $this->vat_number,
            cif: $data->cif ?? $this->cif,
            payment_method_id: $data->payment_method_id ?? $this->payment_method_id,
            roles: $this->roles,
            addresses: $this->addresses,
            contacts: $this->contacts
        );
    }

    public static function fromPrimitives(
        ?int $id,
        int $company_id,
        string $name,
        ?string $comercial_name,
        ?string $vat_number,
        ?string $cif,
        ?int $payment_method_id,
        $roles,
        $addresses,
        $contacts
    ): self {
        return new self(
            id: $id,
            company_id: $company_id,
            name: $name,
            comercial_name: $comercial_name,
            vat_number: $vat_number,
            cif: $cif,
            payment_method_id: $payment_method_id,
            roles: $roles ?? new Collection(),
            addresses: $addresses ?? new Collection(),
            contacts: $contacts ?? new Collection()
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->company_id,
            'name' => $this->name,
            'comercial_name' => $this->comercial_name,
            'vat_number' => $this->vat_number,
            'cif' => $this->cif,
            'payment_method_id' => $this->payment_method_id,
        ];
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getRoles(): Collection
    {
        return $this->roles;
    }
    public function getAddresses(): Collection
    {
        return $this->addresses;
    }
    public function getContacts(): Collection
    {
        return $this->contacts;
    }

    private function validate(): void
    {
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'name' => $this->name,
            'comercial_name' => $this->comercial_name,
            'vat_number' => $this->vat_number,
            'cif' => $this->cif,
            'payment_method_id' => $this->payment_method_id,
            'roles' => $this->roles,
            'addresses' => $this->addresses,
            'contacts' => $this->contacts,
        ];
    }
}
