<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemServiceProfile extends Model
{
    protected $primaryKey = 'item_id';

    public $incrementing = false;

    protected $fillable = ['item_id', 'estimated_time', 'req_scheduling'];

    protected $casts = [
        'req_scheduling' => 'boolean',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
