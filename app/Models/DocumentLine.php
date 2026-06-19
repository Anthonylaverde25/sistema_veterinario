<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'item_id',
        'batch_id',
        'item_snapshots',
        'position',
        'name',
        'description',
        'quantity',
        'unit_price',
        'discount_percent',
        'discount_amount',
        'line_subtotal',
        'tax_amount',
        'line_total',
        'meta',
        'processed_quantity',
        'source_line_id',
        'source_document_id',
        'store_id',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'processed_quantity' => 'decimal:4',
            'unit_price' => 'decimal:4',
            'discount_percent' => 'decimal:4',
            'discount_amount' => 'decimal:4',
            'line_subtotal' => 'decimal:4',
            'tax_amount' => 'decimal:4',
            'line_total' => 'decimal:4',
            'meta' => 'json',
            'item_snapshots' => 'array',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function taxes(): HasMany
    {
        return $this->hasMany(DocumentLineTax::class);
    }

    public function sourceDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'source_document_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
