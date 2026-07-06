<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\BookingCreated;
use App\Listeners\SendGuestBookingEmail;
use App\Listeners\SendAdminBookingEmail;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            BookingCreated::class,
            [SendGuestBookingEmail::class, 'handle']
        );
        Event::listen(
            BookingCreated::class,
            [SendAdminBookingEmail::class, 'handle']
        );
    }
}
