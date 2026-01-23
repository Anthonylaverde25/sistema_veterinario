<?php

declare(strict_types=1);


namespace App\Domain\Entities\Users\DTOs;
use Illuminate\Support\Facades\Hash;
use App\Domain\Enums\UserStatus;

final readonly class UpdateUserData
{
    public function __construct(
        public int $id,
        public ?string $name,
        public ?string $lastName,
        public ?string $email,
        public ?string $phone,
        public ?string $address,
        public ?string $siglas,
        public ?string $color,
        public ?string $password,
        public ?string $observations,
        public ?string $emailVerifiedAt,
        public int|string|null $roleId,
        public ?UserStatus $status,
    ) {
    }

    public static function fromArray(int $id, array $data): self
    {
        return new self(
            id: $id,
            name: array_key_exists('name', $data) ? $data['name'] : null,
            lastName: array_key_exists('last_name', $data) ? $data['last_name'] : null,
            email: array_key_exists('email', $data) ? $data['email'] : null,
            phone: array_key_exists('phone', $data) ? $data['phone'] : null,
            address: array_key_exists('address', $data) ? $data['address'] : null,
            siglas: array_key_exists('siglas', $data) ? $data['siglas'] : null,
            color: array_key_exists('color', $data) ? $data['color'] : null,
            password: array_key_exists('password', $data) ? $data['password'] : null,
            observations: array_key_exists('observations', $data) ? $data['observations'] : null,
            emailVerifiedAt: array_key_exists('email_verified_at', $data) ? $data['email_verified_at'] : null,
            roleId: array_key_exists('role_id', $data) ? $data['role_id'] : null,
            status: array_key_exists('status', $data) ? UserStatus::from($data['status']) : null,
        );
    }

    public function toArray(): array
    {
        $array = [
            'id' => $this->id,
            'name' => $this->name,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'siglas' => $this->siglas,
            'color' => $this->color,
            'password' => $this->password ? Hash::make($this->password) : null,
            'observations' => $this->observations,
            'emailVerifiedAt' => $this->emailVerifiedAt,
            'roleId' => $this->roleId,
        ];

        if ($this->status !== null) {
            $array['status'] = $this->status;
        }

        return $array;
    }
}
