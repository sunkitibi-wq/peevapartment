<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

#[Signature('bookings:auto-cancel')]
#[Description('Automatically cancel unfulfilled bookings where the check-in date has passed.')]
class AutoCancelBookings extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->toDateString();
        
        $expiredBookings = Booking::whereIn('status', ['Pending', 'Confirmed'])
            ->whereDate('checkIn', '<', $today)
            ->get();

        $count = 0;
        foreach ($expiredBookings as $booking) {
            $booking->update([
                'status' => 'Cancelled',
                'roomNumber' => null, // Free up the assigned room if any
            ]);
            $count++;
        }

        $this->info("Auto-cancelled {$count} expired bookings.");
    }
}
