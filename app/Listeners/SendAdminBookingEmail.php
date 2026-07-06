<?php

namespace App\Listeners;

use App\Events\BookingCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Mail\AdminBookingNotification;
use Illuminate\Support\Facades\Mail;

class SendAdminBookingEmail implements ShouldQueue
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
    public function handle(BookingCreated $event): void
    {
        $adminEmail = env('MAIL_FROM_ADDRESS', 'bookings@peev.com.ng');
        Mail::to($adminEmail)->send(new AdminBookingNotification($event->booking));
    }
}
