<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\Shareable;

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
