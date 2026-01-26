<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Domain\Entities\Users\User as EntityUser;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Domain\Enums\UserStatus;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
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
            ? $this->companies->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->toArray()
            : $this->companies()->get(['companies.id', 'companies.name'])->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->toArray(),
        );
    }


    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function activeCompany(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'active_company_id');
    }
}
