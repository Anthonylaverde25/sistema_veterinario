<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Module extends Model
{
    protected $fillable = [
        'code',
        'name',
    ];

    /**
     * Get the companies that have this module licensed locally.
     */
    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    /**
     * Get the users that have explicit access to this module.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
