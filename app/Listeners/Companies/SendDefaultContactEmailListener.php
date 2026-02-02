<?php

namespace App\Listeners\Companies;

use App\Events\Companies\DefaultContactChanged;
use App\Mail\DefaultContactChangedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendDefaultContactEmailListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(DefaultContactChanged $event): void
    {
        // Send to the specified email address
        Mail::to('anthonylaverde1994@gmail.com')->send(new DefaultContactChangedMail($event->companyId, $event->contactId));
    }
}
