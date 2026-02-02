<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'path',
        'type',
        'imageable_id',
        'imageable_type',
    ];

    /**
     * Get the parent imageable model (user, company, etc).
     */
    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }
}
