<?php

namespace App\Observers;

use App\Events\Companies\DefaultAddressChanged;
use App\Models\Address;
use App\Models\Company;

class AddressObserver
{
    /**
     * Handle the Address "updated" event.
     */
    public function updated(Address $address): void
    {
        if ($address->wasChanged('default') && $address->default) {
            // Ensure strictly that it belongs to a company before dispatching company event
            if ($address->addressable_type === Company::class) {
                event(new DefaultAddressChanged($address->addressable_id, $address->id));
            }
        }
    }
}
