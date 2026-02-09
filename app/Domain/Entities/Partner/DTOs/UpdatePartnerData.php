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
        public readonly ?array $roles = null,
    ) {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            comercial_name: $data['comercial_name'] ?? null,
            vat_number: $data['vat_number'] ?? null,
            cif: $data['cif'] ?? null,
            payment_method_id: $data['payment_method_id'] ?? null,
            roles: $data['roles'] ?? null
        );
    }
}
