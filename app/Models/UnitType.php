<?php

namespace App\Models;

use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Model;

class UnitType extends Model
{
    use Shareable;

    protected $fillable = ['company_id', 'name', 'description', 'applicability', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function units()
    {
        return $this->hasMany(Unit::class);
    }
}
