<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domain\Entities\Companies\Company as CompanyEntity;


class Company extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'cif',
    ];


    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function contacts()
    {
        return $this->morphMany(Contact::class, 'contactable');
    }

    public function bankAccounts()
    {
        return $this->morphMany(BankAccount::class, 'bankable');
    }

    public function toEntity(): CompanyEntity
    {
        return CompanyEntity::fromPrimitives($this);
    }
}
