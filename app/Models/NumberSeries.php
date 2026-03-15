<?php

namespace App\Models;

use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NumberSeries extends Model
{
    use HasFactory, Shareable;

    protected $fillable = [
        'company_id',
        'document_type_id',
        'serie',
        'year',
        'current_number',
        'terms',
    ];

    protected $casts = [
        'year' => 'integer',
        'current_number' => 'integer',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }
}
