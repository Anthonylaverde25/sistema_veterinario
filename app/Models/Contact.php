<?php

namespace App\Models;

use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use Shareable, SoftDeletes;

    protected static function getShareableMorphName(): ?string
    {
        return 'contactable';
    }

    protected $fillable = [
        'email',
        'phone',
        'default',
    ];

    protected $casts = [
        'default' => 'boolean',
    ];

    public function contactable()
    {
        return $this->morphTo();
    }


}
