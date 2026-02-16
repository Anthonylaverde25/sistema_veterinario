<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TenantAdminUser extends Model
{
    protected $connection = 'admin';

    protected $table = 'tenant_admin_users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'last_login_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];
}
