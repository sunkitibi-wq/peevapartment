<?php

namespace App\Models;

class Booking extends TenantModel
{
    protected $fillable = [
        'guestName',
        'email',
        'phone',
        'roomType',
        'checkIn',
        'checkOut',
        'status',
        'amount',
        'amountPaid',
        'paymentStatus',
        'roomId',
        'roomNumber',
        'numberOfGuests',
        'specialRequests',
        'source',
        'isLocked',
    ];
}
