<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\TenantModel;

class StaffShift extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'staff_id', 'date', 'shift_type', 'start_time', 'end_time',
        'break_start', 'break_end', 'assigned_zone', 'tenant_id',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'break_start' => 'datetime',
        'break_end' => 'datetime',
    ];

    public function staff()
    {
        return $this->belongsTo(StaffAccount::class, 'staff_id');
    }
}
