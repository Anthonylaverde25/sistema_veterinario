<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItemReturnReason extends Model
{
    use HasFactory;

    protected $table = 'item_return_reasons';

    protected $fillable = [
        'name',
        'is_active',
    ];

    public function serialReturns(): HasMany
    {
        return $this->hasMany(ItemSerialReturn::class, 'item_return_reason_id');
    }
}
