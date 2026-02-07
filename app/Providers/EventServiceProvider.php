<?php

namespace App\Providers;

use App\Infrastructure\Events\Users\UserCreated;
use App\Infrastructure\Events\Users\UserUpdated;
use App\Listeners\Users\LogUserActivityListener;
use App\Listeners\Users\SendWelcomeEmailListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        UserCreated::class => [
            SendWelcomeEmailListener::class,
            LogUserActivityListener::class,
        ],
        UserUpdated::class => [
            LogUserActivityListener::class,
        ],
        \App\Events\Companies\DefaultContactChanged::class => [
            \App\Listeners\Companies\SendDefaultContactEmailListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        \App\Models\Address::observe(\App\Infrastructure\Observers\AddressObserver::class);
        \App\Models\Contact::observe(\App\Infrastructure\Observers\ContactObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
