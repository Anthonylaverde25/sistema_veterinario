<?php

namespace App\Infrastructure\Observers;

use App\Models\Address as EloquentAddress;

class AddressObserver
{
    public function saved(EloquentAddress $address)
    {
        if ($address->default) {
            EloquentAddress::where('addressable_type', $address->addressable_type)
                ->where('addressable_id', $address->addressable_id)
                ->where('id', '!=', $address->id)
                ->update(['default' => false]);
        }
    }
}
