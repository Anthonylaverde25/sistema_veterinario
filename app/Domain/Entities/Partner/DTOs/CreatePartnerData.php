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
        public readonly ?int $payment_method_id,
        public readonly array $roles = [],
        public readonly array $addresses = [], // For initial creation if needed
        public readonly array $contacts = []   // For initial creation if needed
    ) {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            company_id: $data['company_id'],
            name: $data['name'],
            comercial_name: $data['comercial_name'] ?? null,
            vat_number: $data['vat_number'] ?? null,
            cif: $data['cif'] ?? null,
            payment_method_id: $data['payment_method_id'] ?? null,
            roles: $data['roles'] ?? [],
            addresses: $data['addresses'] ?? [],
            contacts: $data['contacts'] ?? []
        );
    }
}
