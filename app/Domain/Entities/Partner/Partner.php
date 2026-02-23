<?php

namespace App\Domain\Entities\Partner;

use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Domain\Enums\PartnerType;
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
        private readonly ?int $currency_id,
        private readonly PartnerType $type,
        private readonly bool $credit_available,
        private readonly bool $grouped_billing,
        private readonly Collection $roles,
        private readonly Collection $addresses,
        private readonly Collection $contacts,
        private readonly Collection $bankAccounts,
        private readonly Collection $saleTaxes,
        private readonly Collection $purchaseTaxes,
        private readonly ?array $rawRoles = null,
        private readonly ?array $rawAddresses = null,
        private readonly ?array $rawContacts = null,
        private readonly ?array $rawBankAccounts = null,
        private readonly ?array $rawSaleTaxIds = null,
        private readonly ?array $rawPurchaseTaxIds = null,
        private readonly ?\DateTime $created_at = null,
        private readonly ?\DateTime $updated_at = null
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
            currency_id: $data->currency_id,
            type: $data->type,
            credit_available: $data->credit_available,
            grouped_billing: $data->grouped_billing,
            roles: new Collection(),
            addresses: new Collection(),
            contacts: new Collection(),
            bankAccounts: new Collection(),
            saleTaxes: new Collection(),
            purchaseTaxes: new Collection(),
            rawRoles: $data->roles,
            rawAddresses: $data->addresses,
            rawContacts: $data->contacts,
            rawBankAccounts: $data->bankAccounts,
            rawSaleTaxIds: $data->sale_tax_ids,
            rawPurchaseTaxIds: $data->purchase_tax_ids,
            created_at: new \DateTime(),
            updated_at: new \DateTime()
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
            currency_id: $data->currency_id ?? $this->currency_id,
            type: $data->type ?? $this->type,
            credit_available: $data->credit_available ?? $this->credit_available,
            grouped_billing: $data->grouped_billing ?? $this->grouped_billing,
            roles: $this->roles,
            addresses: $this->addresses,
            contacts: $this->contacts,
            bankAccounts: $this->bankAccounts,
            saleTaxes: $this->saleTaxes,
            purchaseTaxes: $this->purchaseTaxes,
            rawRoles: $data->roles ?? null, // Roles Sync is placeholder in Repo anyway
            rawAddresses: null, // Address updating isn't supported via single Partner update currently in Repo (it creates morphologicals on create). Update only hits bankAccounts.
            rawContacts: null,
            rawBankAccounts: $data->bankAccounts ?? null,
            rawSaleTaxIds: $data->sale_tax_ids ?? null,
            rawPurchaseTaxIds: $data->purchase_tax_ids ?? null,
            created_at: $this->created_at,
            updated_at: new \DateTime()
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
        ?int $currency_id,
        string|PartnerType $type, // Accept string or Enum
        bool $credit_available,
        bool $grouped_billing,
        $roles,
        $addresses,
        $contacts,
        $bankAccounts,
        $saleTaxes = null,
        $purchaseTaxes = null,
        $created_at = null,
        $updated_at = null
    ): self {
        return new self(
            id: $id,
            company_id: $company_id,
            name: $name,
            comercial_name: $comercial_name,
            vat_number: $vat_number,
            cif: $cif,
            payment_method_id: $payment_method_id,
            currency_id: $currency_id,
            type: $type instanceof PartnerType ? $type : PartnerType::from($type),
            credit_available: $credit_available,
            grouped_billing: $grouped_billing,
            roles: $roles ?? new Collection(),
            addresses: $addresses ?? new Collection(),
            contacts: $contacts ?? new Collection(),
            bankAccounts: $bankAccounts ?? new Collection(),
            saleTaxes: $saleTaxes ?? new Collection(),
            purchaseTaxes: $purchaseTaxes ?? new Collection(),
            rawRoles: null,
            rawAddresses: null,
            rawContacts: null,
            rawBankAccounts: null,
            rawSaleTaxIds: null,
            rawPurchaseTaxIds: null,
            created_at: $created_at ? new \DateTime($created_at) : null,
            updated_at: $updated_at ? new \DateTime($updated_at) : null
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
            'currency_id' => $this->currency_id,
            'type' => $this->type->value,
            'credit_available' => $this->credit_available,
            'grouped_billing' => $this->grouped_billing,
            'sale_taxes' => $this->saleTaxes->toArray(),
            'purchase_taxes' => $this->purchaseTaxes->toArray(),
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

    public function getName(): string
    {
        return $this->name;
    }

    public function getComercialName(): ?string
    {
        return $this->comercial_name;
    }

    public function getVatNumber(): ?string
    {
        return $this->vat_number;
    }

    public function getCif(): ?string
    {
        return $this->cif;
    }

    public function getPaymentMethodId(): ?int
    {
        return $this->payment_method_id;
    }

    public function getCurrencyId(): ?int
    {
        return $this->currency_id;
    }

    public function getType(): PartnerType
    {
        return $this->type;
    }

    public function isCreditAvailable(): bool
    {
        return $this->credit_available;
    }

    public function isGroupedBilling(): bool
    {
        return $this->grouped_billing;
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

    public function getBankAccounts(): Collection
    {
        return $this->bankAccounts;
    }

    public function getSaleTaxes(): Collection
    {
        return $this->saleTaxes;
    }

    public function getPurchaseTaxes(): Collection
    {
        return $this->purchaseTaxes;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at?->format('Y-m-d H:i:s');
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at?->format('Y-m-d H:i:s');
    }

    public function getRawRoles(): ?array
    {
        return $this->rawRoles;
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
    public function getRawSaleTaxIds(): ?array
    {
        return $this->rawSaleTaxIds;
    }
    public function getRawPurchaseTaxIds(): ?array
    {
        return $this->rawPurchaseTaxIds;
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
            'currency_id' => $this->currency_id,
            'type' => $this->type->value,
            'credit_available' => $this->credit_available,
            'grouped_billing' => $this->grouped_billing,
            'roles' => $this->roles->toArray(),
            'addresses' => $this->addresses->toArray(),
            'contacts' => $this->contacts,
            'bank_accounts' => $this->bankAccounts,
            'sale_taxes' => $this->saleTaxes->toArray(),
            'purchase_taxes' => $this->purchaseTaxes->toArray(),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
