<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentLineTax extends Model
{
    protected $fillable = [
        'document_line_id',
        'tax_rate_id',
        'name',
        'percentage',
        'tax_operation',
        'base_amount',
        'tax_amount',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:4',
            'base_amount' => 'decimal:4',
            'tax_amount' => 'decimal:4',
        ];
    }

    public function documentLine(): BelongsTo
    {
        return $this->belongsTo(DocumentLine::class);
    }

    public function taxRate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class);
    }
}
