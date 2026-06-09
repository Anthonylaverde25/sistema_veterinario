<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CancellationReason extends Model
{
    /** @use HasFactory<\Database\Factories\CancellationReasonFactory> */
    use HasFactory;

    protected $fillable = ['country_code', 'reason', 'is_active'];
    protected $casts = [
      'is_active' => 'boolean',
    ];

    public function cancellation(): HasMany
    {
      return $this->hasMany(DocumentCancellation::class);
    }
}
