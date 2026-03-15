<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'precision',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'precision' => 'integer',
    ];

    public function companies()
    {
        return $this->hasMany(Company::class, 'base_currency_id');
    }

    public function partners()
    {
        return $this->hasMany(Partner::class);
    }

    public function exchangeRates()
    {
        return $this->hasMany(ExchangeRate::class);
    }
}
