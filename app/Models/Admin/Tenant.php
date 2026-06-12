<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Tenant extends Model
{
    protected $connection = 'admin';

    protected $table = 'tenants';

    protected $fillable = [
        'name',
        'domain',
        'frontend_url',
        'pos_url',
        'db_host',
        'db_port',
        'db_database',
        'db_username',
        'db_password',
        'modules',
        'theme',
    ];

    protected $casts = [
        'db_port' => 'integer',
        'modules' => 'array',
        'theme' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Tenant $tenant): void {
            $tenant->domain = self::normalizeIdentifier($tenant->domain);
            $tenant->frontend_url = self::normalizeIdentifier($tenant->frontend_url);
            $tenant->pos_url = self::normalizeIdentifier($tenant->pos_url);
        });

        static::creating(function (Tenant $tenant): void {
            if (empty($tenant->theme)) {
                $tenant->theme = [];
            }
        });
    }

    public static function normalizeIdentifier(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = Str::lower(trim($value));

        if ($normalized === '') {
            return null;
        }

        return rtrim($normalized, '/');
    }

    /**
     * Get the mirrored companies for this tenant in the Landlord database.
     */
    public function companies(): HasMany
    {
        return $this->hasMany(TenantCompany::class);
    }
}
