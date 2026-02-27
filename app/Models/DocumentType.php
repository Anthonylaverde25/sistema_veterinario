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
        'document_category_id',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'document_category_id');
    }
}
