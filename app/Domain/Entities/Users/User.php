<?php

namespace App\Domain\Entities\Users;

use App\Domain\Entities\Companies\Company;
use App\Domain\Entities\Roles\Role;
use App\Domain\Entities\Users\DTOs\CreateUserData;
use App\Domain\Entities\Users\DTOs\UpdateUserData;
use App\Domain\Enums\UserStatus;
use App\Models\User as UserModel;
use InvalidArgumentException;

class User
{
    public function __construct(
        private readonly ?int $id,
        private readonly string $name,
        private readonly ?string $lastName,
        private readonly string $email,
        private readonly ?string $phone,
        private readonly ?string $address,
        private readonly string $siglas,
        private readonly string $color,
        private readonly UserStatus $status,
        private readonly ?string $password,
        private readonly int|string|null $roleId = null,
        private readonly ?string $observations = null,
        private readonly ?string $emailVerifiedAt = null,
        private readonly ?Role $role = null,
        private readonly ?int $activeCompanyId = null,
        private readonly ?Company $activeCompany = null,
        private readonly array $companies = [],
        private readonly array $authorizedEmployees = [],
    ) {
        $this->validate();
    }

    /**
     * Create a new User entity
     */
    public static function create(CreateUserData $data): self
    {
        return new self(
            id: null,
            name: $data->name,
            lastName: $data->lastName,
            email: $data->email,
            phone: $data->phone,
            address: $data->address,
            siglas: $data->siglas,
            color: $data->color,
            status: $data->status,
            password: $data->password,
            observations: $data->observations,
            emailVerifiedAt: $data->emailVerifiedAt,
            roleId: $data->roleId,
            activeCompanyId: $data->activeCompanyId ?? null,
        );
    }

    /**
     * Update an existing BankAccount entity
     */
    public static function update(int $id, UpdateUserData $data): self
    {
        return new self(
            id: $id,
            name: $data->name,
            lastName: $data->lastName,
            email: $data->email,
            phone: $data->phone,
            address: $data->address,
            siglas: $data->siglas,
            color: $data->color,
            status: $data->status,
            password: $data->password,
            observations: $data->observations,
            emailVerifiedAt: $data->emailVerifiedAt,
            roleId: $data->roleId,
            activeCompanyId: $data->activeCompanyId ?? null,
        );
    }

    /**
     * Convert Eloquent model to domain entity
     */
    public static function fromPrimitives(UserModel $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            lastName: $user->last_name,
            email: $user->email,
            phone: $user->phone,
            address: $user->address,
            siglas: $user->siglas,
            color: $user->color,
            status: $user->status instanceof UserStatus ? $user->status : UserStatus::from($user->status),
            password: $user->password,
            roleId: $user->role_id,
            observations: $user->observations,
            emailVerifiedAt: $user->email_verified_at,
            role: $user->relationLoaded('role') && $user->role ? $user->role->toEntity() : null,
            activeCompanyId: $user->active_company_id,
            activeCompany: $user->relationLoaded('activeCompany') && $user->activeCompany ? Company::fromPrimitives($user->activeCompany) : null,
            companies: $user->relationLoaded('companies')
                ? $user->companies->map(function ($c) {
                    /** @var \App\Models\Company $c */
                    return ['id' => $c->id, 'name' => $c->name];
                })->toArray()
                : $user->companies()->get(['companies.id', 'companies.name'])->map(function ($c) {
                    /** @var \App\Models\Company $c */
                    return ['id' => $c->id, 'name' => $c->name];
                })->toArray(),
            authorizedEmployees: $user->relationLoaded('authorizedEmployees')
                ? $user->authorizedEmployees->map(function ($emp) {
                    /** @var \App\Models\Employee $emp */
                    return \App\Domain\Entities\Employee\Employee::fromPrimitives(
                        id: $emp->id,
                        company_id: $emp->company_id,
                        department_id: $emp->department_id,
                        job_position_id: $emp->job_position_id,
                        first_name: $emp->first_name,
                        last_name: $emp->last_name,
                        document_type: $emp->document_type,
                        document_number: $emp->document_number,
                        birth_date: $emp->birth_date?->format('Y-m-d'),
                        gender: $emp->gender,
                        hire_date: $emp->hire_date->format('Y-m-d'),
                        termination_date: $emp->termination_date?->format('Y-m-d'),
                        status: $emp->status,
                    );
                })->toArray()
                : [],
        );
    }

    private function validate(): void
    {
        $this->validateRoleId($this->roleId);
        $this->validateEmail($this->email);
        $this->validateName($this->name);
        $this->validateSiglas($this->siglas);
        $this->validateColor($this->color);
    }

    private function validateRoleId(int|string|null $roleId): void
    {
        if ($roleId !== null && ! is_int($roleId) && ! is_string($roleId)) {
            throw new InvalidArgumentException('Role ID must be an integer, string, or null');
        }
    }

    private function validateEmail(string $email): void
    {
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email format: {$email}");
        }
    }

    private function validateName(string $name): void
    {
        if (empty(trim($name))) {
            throw new InvalidArgumentException('Name cannot be empty');
        }

        if (strlen($name) > 255) {
            throw new InvalidArgumentException('Name cannot exceed 255 characters');
        }
    }

    private function validateSiglas(string $siglas): void
    {
        if (strlen($siglas) !== 3) {
            throw new InvalidArgumentException('Siglas must be exactly 3 characters');
        }

        if (strtoupper($siglas) !== $siglas) {
            throw new InvalidArgumentException('Siglas must be uppercase');
        }
    }

    private function validateColor(string $color): void
    {
        if (! preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
            throw new InvalidArgumentException('Color must be a valid hex color code');
        }
    }

    // Business Logic Methods
    public function activate(): User
    {
        return new self(
            $this->id,
            $this->name,
            $this->lastName,
            $this->email,
            $this->phone,
            $this->address,
            $this->siglas,
            $this->color,
            UserStatus::ACTIVE,
            $this->password,
            $this->roleId,
            $this->observations,
            $this->emailVerifiedAt,
            $this->role,
            $this->activeCompanyId,
            $this->activeCompany,
        );
    }

    public function toModel(): UserModel
    {
        $attributes = $this->toArray();

        if ($this->id) {
            $model = UserModel::find($this->id);
            $model?->fill($attributes);

            return $model ?? new UserModel($attributes);
        }

        return new UserModel($attributes);
    }

    public function deactivate(): User
    {
        return new self(
            $this->id,
            $this->name,
            $this->lastName,
            $this->email,
            $this->phone,
            $this->address,
            $this->siglas,
            $this->color,
            UserStatus::INACTIVE,
            $this->password,
            $this->roleId,
            $this->observations,
            $this->emailVerifiedAt,
            $this->role,
            $this->activeCompanyId,
            $this->activeCompany,
        );
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::ACTIVE;
    }

    public function needsPasswordChange(): bool
    {
        return $this->status === UserStatus::CHANGE_PASSWORD;
    }

    public function getFullName(): string
    {
        return trim("{$this->name} {$this->lastName}");
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getSiglas(): string
    {
        return $this->siglas;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function getStatus(): UserStatus
    {
        return $this->status;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function getEmailVerifiedAt(): ?string
    {
        return $this->emailVerifiedAt;
    }

    public function getRoleId(): int|string|null
    {
        return $this->roleId;
    }

    public function getRole(): ?Role
    {
        return $this->role;
    }

    public function getActiveCompanyId(): ?int
    {
        return $this->activeCompanyId;
    }

    public function getActiveCompany(): ?Company
    {
        return $this->activeCompany;
    }

    public function getCompanies(): array
    {
        return $this->companies;
    }

    public function getAuthorizedEmployees(): array
    {
        return $this->authorizedEmployees;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'siglas' => $this->siglas,
            'color' => $this->color,
            'status' => $this->status->value,
            'password' => $this->password,
            'observations' => $this->observations,
            'email_verified_at' => $this->emailVerifiedAt,
            'role_id' => $this->roleId,
            'active_company_id' => $this->activeCompanyId,
            'companies' => $this->companies,
            'authorized_employees' => $this->authorizedEmployees,
        ];
    }
}
