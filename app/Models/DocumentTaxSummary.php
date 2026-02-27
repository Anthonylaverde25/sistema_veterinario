<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentTaxSummary extends Model
{
    protected $fillable = [
        'document_id',
        'tax_rate_id',
        'name',
        'rate',
        'tax_operation',
        'base_amount',
        'tax_amount',
    ];

    protected function casts(): array
    {
        return [
            'rate' => 'decimal:4',
            'base_amount' => 'decimal:4',
            'tax_amount' => 'decimal:4',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function taxRate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class);
    }
}
