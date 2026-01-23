<?php
declare(strict_types=1);

namespace App\Domain\Entities\Users\DTOs;

use Illuminate\Support\Facades\Hash;
use App\Domain\Enums\UserStatus;
use DateTime;

final readonly class CreateUserData
{

    public function __construct(
        public ?int $id,
        public string $name,
        public ?string $lastName,
        public string $email,
        public ?string $phone,
        public ?string $address,
        public string $siglas,
        public string $color,
        public UserStatus $status,
        public string $password,
        public ?string $observations,
        public ?DateTime $emailVerifiedAt,
        public int|string $roleId,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'],
            lastName: $data['last_name'] ?? null,
            email: $data['email'],
            phone: $data['phone'] ?? null,
            address: $data['address'] ?? null,
            siglas: $data['siglas'] ?? 'AAA',
            color: $data['color'] ?? '#000000',
            status: UserStatus::from($data['status'] ?? UserStatus::CHANGE_PASSWORD->value),
            password: $data['password'],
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
