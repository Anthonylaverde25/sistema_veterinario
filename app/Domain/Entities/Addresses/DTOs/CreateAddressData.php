<?php

declare(strict_types=1);

namespace App\Domain\Entities\Addresses\DTOs;

final readonly class CreateAddressData
{
    public function __construct(
        public string $street,
        public ?string $street_2,
        public ?string $city,
        public ?string $state,
        public ?string $postalCode,
        public string $country,
        public bool $isDefault = false,
        public ?float $latitude = null,
        public ?float $longitude = null,
        public ?string $county = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            street: $data['street'],
            street_2: $data['street_2'] ?? null,
            city: $data['city'] ?? null,
            state: $data['state'] ?? null,
            postalCode: $data['postal_code'] ?? null,
            country: $data['country'] ?? 'Argentina',
            isDefault: $data['default'] ?? false,
            latitude: isset($data['latitude']) ? (float) $data['latitude'] : null,
            longitude: isset($data['longitude']) ? (float) $data['longitude'] : null,
            county: $data['county'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'street' => $this->street,
            'street_2' => $this->street_2,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
            'default' => $this->isDefault,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'county' => $this->county,
        ];
    }
}
