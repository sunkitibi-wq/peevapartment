<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\TenantModel;

class GuestReview extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'guest_id', 'booking_id', 'overall_rating', 'cleanliness', 'comfort',
        'location', 'staff_rating', 'value', 'comment', 'is_anonymous',
        'staff_reply', 'tenant_id',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    public function guest()
    {
        return $this->belongsTo(User::class, 'guest_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
