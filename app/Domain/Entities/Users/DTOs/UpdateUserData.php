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
        public ?int $roleId,
    ) {
    }

    public static function fromArray(int $id, array $data): self
    {
        return new self(
            id: $id,
            name: $data['name'] ?? null,
            lastName: $data['last_name'] ?? null,
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
            address: $data['address'] ?? null,
            siglas: $data['siglas'] ?? 'AAA',
            color: $data['color'] ?? '#000000',
            password: $data['password'] ?? null,
            observations: $data['observations'] ?? null,
            emailVerifiedAt: $data['email_verified_at'] ?? null,
            roleId: $data['role_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'siglas' => $this->siglas,
            'color' => $this->color,
            'status' => UserStatus::CHANGE_PASSWORD,
            'password' => Hash::make($this->password),
            'observations' => $this->observations,
            'emailVerifiedAt' => $this->emailVerifiedAt,
            'roleId' => $this->roleId,
        ];
    }
}
