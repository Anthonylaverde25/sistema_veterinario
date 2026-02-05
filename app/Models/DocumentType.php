<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'code',
        'category',
        'sort_order',
        'is_active',
    ];


    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function numberSeries(): HasMany
    {
        return $this->hasMany(NumberSeries::class);
    }
}
