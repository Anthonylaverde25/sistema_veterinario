<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Shareable;

class NumberSeries extends Model
{
    use Shareable;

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
