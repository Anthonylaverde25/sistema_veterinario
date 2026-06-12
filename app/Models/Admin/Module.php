<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Module extends Model
{
    protected $connection = 'admin';

    protected $table = 'modules';

    protected $fillable = [
        'code',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the tenant companies that have this module licensed.
     */
    public function tenantCompanies(): BelongsToMany
    {
        return $this->belongsToMany(TenantCompany::class, 'company_module');
    }
}
