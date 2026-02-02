<?php

namespace App\Models;

use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domain\Entities\Addresses\Address as AddressEntity;

class Address extends Model
{
    use Shareable, SoftDeletes;

    protected static function getShareableMorphName(): ?string
    {
        return 'addressable';
    }

    protected $fillable = [
        'street',
        'street_2',
        'city',
        'state',
        'postal_code',
        'country',
        'addressable_id',
        'addressable_type',
        'default',
    ];

    protected $casts = [
        'default' => 'boolean',
    ];

    /**
     * Relación polimórfica inversa.
     * Una dirección pertenece a un modelo (Company, User, etc.)
     */
    public function addressable()
    {
        return $this->morphTo();
    }

    public function toEntity(): AddressEntity
    {
        return AddressEntity::fromPrimitives($this);
    }
}
