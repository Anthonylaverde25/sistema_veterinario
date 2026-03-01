<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'code',
        'module',
        'settings',
        'sort_order',
        'is_active',
    ];


    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'json',
    ];

    public function numberSeries(): HasMany
    {
        return $this->hasMany(NumberSeries::class);
    }
}
