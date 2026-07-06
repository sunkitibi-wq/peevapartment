<x-mail::message>
# New Booking Alert

A new booking has been made.

**Guest:** {{ $booking->guestName }} ({{ $booking->email ?? 'No email' }}, {{ $booking->phone ?? 'No phone' }})  
**Room:** {{ $booking->roomType }}  
**Check-in:** {{ $booking->checkIn }}  
**Check-out:** {{ $booking->checkOut }}  
**Total Amount:** ₦{{ number_format($booking->amount, 2) }}  
**Reference:** {{ $booking->paystackRef ?? $booking->id }}

<x-mail::button :url="config('app.url') . '/admin'">
View Admin Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }} System
</x-mail::message>
