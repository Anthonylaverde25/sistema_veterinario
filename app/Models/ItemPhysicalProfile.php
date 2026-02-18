<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPhysicalProfile extends Model
{
    protected $primaryKey = 'item_id';
    public $incrementing = false;

    protected $fillable = ['item_id', 'barcode', 'weight', 'dimensions', 'is_inventoriable'];

    protected $casts = [
        'weight' => 'decimal:4',
        'dimensions' => 'array',
        'is_inventoriable' => 'boolean',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
