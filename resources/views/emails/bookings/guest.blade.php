<x-mail::message>
# Booking Confirmation

Hi {{ $booking->guestName }},

Thank you for choosing {{ config('app.name') }}! Your stay at **{{ $booking->roomType ?? 'our property' }}** is confirmed.

**Booking Reference:** {{ $booking->paystackRef ?? $booking->id }}  
**Check-in:** {{ $booking->checkIn ?? 'TBD' }} at 2:00 PM  
**Check-out:** {{ $booking->checkOut ?? 'TBD' }} at 12:00 PM  

**Total Amount:** ₦{{ number_format($booking->amount, 2) }}
**Amount Paid:** ₦{{ number_format($booking->amountPaid ?? 0, 2) }}

@php
    $balance = max(0, $booking->amount - ($booking->amountPaid ?? 0));
@endphp

@if($balance > 0)
**Balance Due:** ₦{{ number_format($balance, 2) }}

<x-mail::button :url="config('app.frontend_url') . '/pay/' . $booking->id" color="success">
Pay Outstanding Balance Online
</x-mail::button>
@else
<x-mail::button :url="config('app.frontend_url')">
View Your Booking
</x-mail::button>
@endif

If you have any questions, please reply to this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
