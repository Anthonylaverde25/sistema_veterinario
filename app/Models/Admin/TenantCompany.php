<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TenantCompany extends Model
{
    protected $connection = 'admin';

    protected $table = 'tenant_companies';

    protected $fillable = [
        'tenant_id',
        'local_company_id',
        'name',
    ];

    protected $casts = [
        'local_company_id' => 'integer',
    ];

    /**
     * Get the tenant that owns this company mirror.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the licensed modules for this company.
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'company_module');
    }
}
