<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemCost extends Model
{
    protected $fillable = ['item_id', 'cost', 'effective_date'];

    protected $casts = [
        'cost' => 'decimal:4',
        'effective_date' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
