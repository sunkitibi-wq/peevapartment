<?php

namespace App\Listeners;

use App\Events\BookingCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Mail\GuestBookingConfirmation;
use Illuminate\Support\Facades\Mail;

class SendGuestBookingEmail implements ShouldQueue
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
        if ($event->booking->email) {
            Mail::to($event->booking->email)->send(new GuestBookingConfirmation($event->booking));
        }
    }
}
