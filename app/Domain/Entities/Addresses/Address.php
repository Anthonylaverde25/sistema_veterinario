<?php
declare(strict_types=1);
namespace App\Domain\Entities\Addresses;

use App\Domain\Entities\Addresses\DTOs\{CreateAddressData, UpdateAddressData};
use App\Models\Address as EloquentAddress;

final class Address
{
    private function __construct(
        private readonly int|null $id,
        private readonly string $street,
        private readonly string|null $street_2,
        private readonly string|null $city,
        private readonly string|null $state,
        private readonly string|null $postalCode,
        private readonly string $country,
        private readonly int|null $addressableId,
        private readonly string|null $addressableType,
        private readonly bool $default,
    ) {
    }

    /**
     * Create a new Address entity
     * @param CreateAddressData $data
     * @return Address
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
            addressableId: null,
            addressableType: null,
            default: $data->isDefault,
        );
    }

    /**
     * Update an existing Address entity
     * @param int $id
     * @param UpdateAddressData $data
     * @return Address
     */
    /**
     * Update an existing Address entity
     * @param UpdateAddressData $data
     * @return Address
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
            addressableId: $this->addressableId,
            addressableType: $this->addressableType,
            default: $data->isDefault,
        );
    }

    /**
     * Update an existing Address entity
     * @param int $id
     * @param UpdateAddressData $data
     * @return Address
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
            addressableId: null,
            addressableType: null,
            default: $data->isDefault,
        );
    }

    /**
     * Convert Eloquent model to domain entity
     * @param EloquentAddress $address
     * @return Address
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
            addressableId: $address->addressable_id,
            addressableType: $address->addressable_type,
            default: $address->default ?? false,
        );
    }

    /**
     * Convert domain entity to array for Eloquent creation
     * @return array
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
            'default' => $this->default,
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
}
