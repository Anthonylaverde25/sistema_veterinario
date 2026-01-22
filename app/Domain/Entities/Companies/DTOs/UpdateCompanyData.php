<?php
declare(strict_types=1);
namespace App\Domain\Entities\Companies\DTOs;

final readonly class UpdateCompanyData
{
    public function __construct(
        public string $name,
        public string $cif,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            cif: $data['cif'],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'cif' => $this->cif,
        ];
    }
}
