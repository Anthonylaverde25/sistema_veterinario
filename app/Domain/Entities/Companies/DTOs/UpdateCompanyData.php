<?php
declare(strict_types=1);
namespace App\Domain\Entities\Companies\DTOs;

final readonly class UpdateCompanyData
{
    public function __construct(
        public ?string $name,
        public ?string $cif,
        public ?string $website,
        public ?string $brand_color,
        public mixed $logo = null,
        public mixed $favicon = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            cif: $data['cif'] ?? null,
            website: $data['website'] ?? null,
            brand_color: $data['brand_color'] ?? null,
            logo: $data['logo'] ?? null,
            favicon: $data['favicon'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'cif' => $this->cif,
            'website' => $this->website,
            'brand_color' => $this->brand_color,
            'logo' => $this->logo,
            'favicon' => $this->favicon,
        ];
    }
}
