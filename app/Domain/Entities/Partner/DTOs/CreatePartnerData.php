<?php

namespace App\Domain\Entities\Partner\DTOs;

class CreatePartnerData
{
    public function __construct(
        public readonly int $company_id,
        public readonly string $name,
        public readonly ?string $comercial_name,
        public readonly ?string $vat_number,
        public readonly ?string $cif,
        public readonly ?int $payment_method_id = null,
        public readonly ?int $currency_id = null,
        public readonly array $roles = [],
        public readonly array $addresses = [], // For initial creation if needed
        public readonly ?array $contacts = [],
        public readonly ?array $bankAccounts = [], // For initial creation if needed
        public readonly \App\Domain\Enums\PartnerType $type = \App\Domain\Enums\PartnerType::COMPANY, // Default
        public readonly bool $credit_available = false,
        public readonly bool $grouped_billing = false,
        public readonly array $sale_tax_ids = [],
        public readonly array $purchase_tax_ids = []
    ) {}

    public static function fromRequest(array $data): self
    {
        $roles = $data['roles'] ?? [];

        if (isset($data['role'])) {
            $roles = [$data['role']];
        }

        // If 'client_supplier', add 'client' and 'supplier'
        if (
            (isset($data['role']) && $data['role'] === 'client_supplier') ||
            (isset($data['roles']) && in_array('client_supplier', $data['roles']))
        ) {
            $roles = ['client', 'supplier'];
        }

        return new self(
            company_id: $data['company_id'] ?? null,
            name: $data['name'],
            comercial_name: $data['comercial_name'] ?? null,
            vat_number: $data['vat_number'] ?? null,
            cif: $data['cif'] ?? null,
            payment_method_id: $data['payment_method_id'] ?? null,
            currency_id: $data['currency_id'] ?? null,
            roles: $roles,
            addresses: $data['address'] ?? [],
            contacts: $data['contact'] ?? [],
            bankAccounts: $data['bank_accounts'] ?? [],
            type: isset($data['type']) ? \App\Domain\Enums\PartnerType::tryFrom($data['type']) ?? \App\Domain\Enums\PartnerType::COMPANY : \App\Domain\Enums\PartnerType::COMPANY,
            credit_available: $data['credit_available'] ?? false,
            grouped_billing: $data['grouped_billing'] ?? false,
            sale_tax_ids: $data['sale_tax_ids'] ?? [],
            purchase_tax_ids: $data['purchase_tax_ids'] ?? []
        );
    }
}
