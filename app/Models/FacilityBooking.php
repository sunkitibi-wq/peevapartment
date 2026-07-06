<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\TenantModel;

class FacilityBooking extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'guest_id', 'facility_id', 'facility_type', 'date', 'start_time',
        'end_time', 'number_of_guests', 'status', 'tenant_id',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function guest()
    {
        return $this->belongsTo(User::class, 'guest_id');
    }
}
