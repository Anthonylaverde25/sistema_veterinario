<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'name',
        'account_holder',
        'account_number',
        'swift',
        'default',
        'bankable_id',
        'bankable_type',
    ];

    protected $casts = [
        'default' => 'boolean',
    ];

    /**
     * Relación polimórfica inversa.
     * Una cuenta bancaria pertenece a un modelo (Company, User, etc.)
     */
    public function bankable()
    {
        return $this->morphTo();
    }
}
