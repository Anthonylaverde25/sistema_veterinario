<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Domain\Entities\Users\User as EntityUser;
use App\Domain\Enums\UserStatus;
use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, Shareable, SoftDeletes;

    /** Scope por empresa activa: usuarios que pertenecen a la empresa (pivot company_user). */
    protected static function getShareableCompaniesRelation(): ?string
    {
        return 'companies';
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
        'employee_id',
        'name',
        'last_name',
        'email',
        'phone',
        'address',
        'siglas',
        'color',
        'status',
        'email_verified_at',
        'observations',
        'password',
        'active_company_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted()
    {
        static::created(function ($user) {
            if ($user->role_id) {
                $role = Role::find($user->role_id);
                $roleName = $role?->code;

                if ($roleName === 'super_admin' || $roleName === 'admin') {
                    $company_ids = Company::all()->pluck('id')->toArray();
                    $user->companies()->syncWithoutDetaching($company_ids);
                    $user->update(['active_company_id' => $company_ids[0]]);
                }

                if ($roleName !== 'super_admin' && $roleName !== 'admin') {
                    if (Auth::check()) {
                        $activeCompanyId = Auth::user()->active_company_id;
                        $user->companies()->syncWithoutDetaching([$activeCompanyId]);
                        $user->update(['active_company_id' => $activeCompanyId]);
                    }
                }
            }
        });
    }

    public function toEntity(): EntityUser
    {
        return new EntityUser(
            id: $this->id,
            name: $this->name,
            lastName: $this->last_name,
            email: $this->email,
            phone: $this->phone,
            address: $this->address,
            siglas: $this->siglas,
            color: $this->color,
            status: UserStatus::from($this->status),
            password: $this->password,
            observations: $this->observations,
            emailVerifiedAt: $this->email_verified_at,
            roleId: $this->role_id,
            role: $this->relationLoaded('role') && $this->role ? $this->role->toEntity() : null,
            activeCompanyId: $this->active_company_id,
            activeCompany: $this->relationLoaded('activeCompany') && $this->activeCompany ? $this->activeCompany->toEntity() : null,
            companies: $this->relationLoaded('companies')
            ? $this->companies->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->toArray()
            : $this->companies()->get(['companies.id', 'companies.name'])->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->toArray(),
            authorizedEmployees: $this->relationLoaded('authorizedEmployees')
            ? $this->authorizedEmployees->map(function ($emp) {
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

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function activeCompany(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'active_company_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /** Relaciones de Auditoría de Documentos */
    public function createdDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'created_by');
    }

    public function issuedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'issued_by');
    }

    public function updatedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'updated_by');
    }

    public function cancelledDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'cancelled_by');
    }

    /**
     * Get the modules explicitly assigned to this user.
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class);
    }

    /**
     * Get the authorized employees for this terminal user.
     */
    public function authorizedEmployees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employee_user');
    }

    /**
     * Check if the user has access to a given module.
     *
     * Access logic:
     * 1. The module must be licensed (active) for the user's active company.
     * 2. Admin/SuperAdmin roles bypass module_user checks (implicit full access).
     * 3. Regular users need an explicit record in module_user.
     */
    public function hasModuleAccess(string $moduleCode): bool
    {
        $activeCompanyId = $this->active_company_id;

        if ($activeCompanyId === null) {
            return false;
        }

        // Check if the module is licensed for the active company
        $module = Module::whereHas('companies', function ($query) use ($activeCompanyId): void {
            $query->where('companies.id', $activeCompanyId);
        })->where('code', $moduleCode)->first();

        if ($module === null) {
            return false;
        }

        // Admin and SuperAdmin have implicit access to all licensed modules
        /** @var Role|null $role */
        $role = $this->relationLoaded('role') ? $this->role : $this->role()->first();

        if ($role !== null && ($role->code === 'super_admin' || $role->code === 'admin')) {
            return true;
        }

        // Regular users need explicit access via module_user
        return $this->modules()->where('modules.code', $moduleCode)->exists();
    }
}
