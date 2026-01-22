<?php
declare(strict_types=1);
namespace App\Domain\Entities\Companies\DTOs;

final readonly class CreateCompanyData
{
    public function __construct(
        public string $name,
        public string $cif,
        public array $addresses = [],
        public array $contacts = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            cif: $data['cif'],
            addresses: $data['addresses'] ?? [],
            contacts: $data['contacts'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'cif' => $this->cif,
            'addresses' => $this->addresses,
            'contacts' => $this->contacts,
        ];
    }
}
