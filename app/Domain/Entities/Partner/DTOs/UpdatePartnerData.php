<?php

namespace App\Domain\Entities\Partner\DTOs;

class UpdatePartnerData
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $comercial_name = null,
        public readonly ?string $vat_number = null,
        public readonly ?string $cif = null,
        public readonly ?int $payment_method_id = null,
        public readonly ?int $currency_id = null,
        public readonly ?array $roles = null,
        public readonly ?array $bankAccounts = null,
        public readonly ?array $addresses = null,
        public readonly ?array $contacts = null,
        public readonly ?\App\Domain\Enums\PartnerType $type = null,
        public readonly ?bool $credit_available = null,
        public readonly ?bool $grouped_billing = null,
        public readonly ?array $sale_tax_ids = null,
        public readonly ?array $purchase_tax_ids = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            comercial_name: $data['comercial_name'] ?? null,
            vat_number: $data['vat_number'] ?? null,
            cif: $data['cif'] ?? null,
            payment_method_id: $data['payment_method_id'] ?? null,
            currency_id: $data['currency_id'] ?? null,
            roles: $data['roles'] ?? null,
            bankAccounts: $data['bank_accounts'] ?? null,
            addresses: $data['address'] ?? $data['addresses'] ?? null,
            contacts: $data['contact'] ?? $data['contacts'] ?? null,
            type: isset($data['type']) ? \App\Domain\Enums\PartnerType::tryFrom($data['type']) : null,
            credit_available: $data['credit_available'] ?? null,
            grouped_billing: $data['grouped_billing'] ?? null,
            sale_tax_ids: $data['sale_tax_ids'] ?? null,
            purchase_tax_ids: $data['purchase_tax_ids'] ?? null
        );
    }
}
