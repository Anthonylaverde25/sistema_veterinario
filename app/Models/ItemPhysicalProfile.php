<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPhysicalProfile extends Model
{
    protected $primaryKey = 'item_id';
    public $incrementing = false;

    protected $fillable = [
        'item_id',
        'barcode',
        'weight',
        'dimension_length',
        'dimension_width',
        'dimension_height',
        'dimension_unit',
        'is_inventoriable',
    ];

    protected $casts = [
        'weight' => 'decimal:4',
        'dimension_length' => 'decimal:1',
        'dimension_width' => 'decimal:1',
        'dimension_height' => 'decimal:1',
        'is_inventoriable' => 'boolean',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
