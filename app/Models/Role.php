<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property bool $active
 */
class Role extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
    ];


    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Accessor to allow accessing is_active as active
    public function getActiveAttribute(): bool
    {
        return (bool) $this->is_active;
    }

    public function toEntity(): \App\Domain\Entities\Roles\Role
    {
        return \App\Domain\Entities\Roles\Role::fromPrimitives($this);
    }
}
