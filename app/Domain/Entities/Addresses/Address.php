<?php

declare(strict_types=1);

namespace App\Domain\Entities\Addresses;

use App\Domain\Entities\Addresses\DTOs\CreateAddressData;
use App\Domain\Entities\Addresses\DTOs\UpdateAddressData;
use App\Models\Address as EloquentAddress;

final class Address
{
    private function __construct(
        private readonly ?int $id,
        private readonly string $street,
        private readonly ?string $street_2,
        private readonly ?string $city,
        private readonly ?string $state,
        private readonly ?string $postalCode,
        private readonly string $country,
        private readonly ?string $county,
        private readonly ?int $addressableId,
        private readonly ?string $addressableType,
        private readonly bool $default,
        private readonly ?float $latitude,
        private readonly ?float $longitude,
    ) {}

    /**
     * Create a new Address entity
     */
    public static function create(CreateAddressData $data): self
    {
        return new self(
            id: null,
            street: $data->street,
            street_2: $data->street_2,
            city: $data->city,
            state: $data->state,
            postalCode: $data->postalCode,
            country: $data->country,
            county: $data->county,
            addressableId: null,
            addressableType: null,
            default: $data->isDefault,
            latitude: $data->latitude,
            longitude: $data->longitude,
        );
    }

    /**
     * Update an existing Address entity
     */
    public function updateFrom(UpdateAddressData $data): self
    {
        return new self(
            id: $this->id,
            street: $data->street,
            street_2: $data->street_2,
            city: $data->city,
            state: $data->state,
            postalCode: $data->postalCode,
            country: $data->country,
            county: $data->county,
            addressableId: $this->addressableId,
            addressableType: $this->addressableType,
            default: $data->isDefault,
            latitude: $data->latitude,
            longitude: $data->longitude,
        );
    }

    /**
     * Update an existing Address entity
     */
    public static function update(int $id, UpdateAddressData $data): self
    {
        return new self(
            id: $id,
            street: $data->street,
            street_2: $data->street_2,
            city: $data->city,
            state: $data->state,
            postalCode: $data->postalCode,
            country: $data->country,
            county: $data->county,
            addressableId: null,
            addressableType: null,
            default: $data->isDefault,
            latitude: $data->latitude,
            longitude: $data->longitude,
        );
    }

    /**
     * Convert Eloquent model to domain entity
     */
    public static function fromPrimitives(EloquentAddress $address): self
    {
        return new self(
            id: $address->id,
            street: $address->street,
            street_2: $address->street_2,
            city: $address->city,
            state: $address->state,
            postalCode: $address->postal_code,
            country: $address->country,
            county: $address->county,
            addressableId: $address->addressable_id,
            addressableType: $address->addressable_type,
            default: $address->default ?? false,
            latitude: $address->latitude ? (float) $address->latitude : null,
            longitude: $address->longitude ? (float) $address->longitude : null,
        );
    }

    /**
     * Convert domain entity to array for Eloquent creation
     */
    public function toPrimitives(): array
    {
        return [
            'street' => $this->street,
            'street_2' => $this->street_2,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
            'county' => $this->county,
            'default' => $this->default,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function getStreet2(): ?string
    {
        return $this->street_2;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function getCounty(): ?string
    {
        return $this->county;
    }

    public function getAddressableId(): ?int
    {
        return $this->addressableId;
    }

    public function getAddressableType(): ?string
    {
        return $this->addressableType;
    }

    public function getDefault(): bool
    {
        return $this->default;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }
}
