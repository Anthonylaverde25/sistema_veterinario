<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemSerialReturn extends Model
{
    use HasFactory;

    protected $table = 'item_serial_returns';

    protected $fillable = [
        'item_serial_id',
        'document_id',
        'item_return_reason_id',
        'customer_notes',
        'is_processed',
        'processed_by',
        'processed_at',
        'technical_notes',
    ];

    protected $casts = [
        'is_processed' => 'boolean',
        'processed_at' => 'datetime',
    ];

    public function itemSerial(): BelongsTo
    {
        return $this->belongsTo(ItemSerial::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function reason(): BelongsTo
    {
        return $this->belongsTo(ItemReturnReason::class, 'item_return_reason_id');
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
