<?php

namespace App\Observers;

use App\Events\Companies\DefaultContactChanged;
use App\Models\Contact;
use App\Models\Company;

class ContactObserver
{
    /**
     * Handle the Contact "updated" event.
     */
    public function updated(Contact $contact): void
    {
        if ($contact->wasChanged('default') && $contact->default) {
            // Ensure strictly that it belongs to a company before dispatching company event
            if ($contact->contactable_type === Company::class) {
                event(new DefaultContactChanged($contact->contactable_id, $contact->id));
            }
        }
    }
}
