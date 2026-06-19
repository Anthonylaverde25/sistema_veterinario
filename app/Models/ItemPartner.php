<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemPartner extends Model
{
    protected $table = 'item_partner';

    protected $fillable = [
        'item_id',
        'partner_id',
        'is_default',
        'provider_sku',
        'internal_code',
        'purchase_price',
        'lead_time_days',
        'min_order_quantity',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'purchase_price' => 'decimal:4',
        'min_order_quantity' => 'decimal:4',
        'lead_time_days' => 'integer',
        'is_active' => 'boolean',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}
