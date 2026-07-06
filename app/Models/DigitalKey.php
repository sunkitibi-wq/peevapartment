<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\TenantModel;

class DigitalKey extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'booking_id', 'room_number', 'tenant_id', 'is_active',
        'issued_at', 'expires_at', 'last_synced_at', 'key_data',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'issued_at' => 'datetime',
        'expires_at' => 'datetime',
        'last_synced_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function accessLogs()
    {
        return $this->hasMany(DigitalKeyAccessLog::class);
    }
}
