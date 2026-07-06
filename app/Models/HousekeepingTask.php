<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\TenantModel;

class HousekeepingTask extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'assigned_to', 'assigned_by', 'room_number', 'block', 'task_type',
        'priority', 'status', 'scheduled_date', 'completed_at', 'verified_at',
        'verified_by', 'notes', 'before_photos', 'after_photos', 'supplies_used',
        'condition_before', 'condition_after', 'guest_in_room', 'do_not_disturb',
        'tenant_id',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'completed_at' => 'datetime',
        'verified_at' => 'datetime',
        'before_photos' => 'array',
        'after_photos' => 'array',
        'supplies_used' => 'array',
        'guest_in_room' => 'boolean',
        'do_not_disturb' => 'boolean',
    ];

    public function assignee()
    {
        return $this->belongsTo(StaffAccount::class, 'assigned_to');
    }

    public function assigner()
    {
        return $this->belongsTo(StaffAccount::class, 'assigned_by');
    }

    public function verifier()
    {
        return $this->belongsTo(StaffAccount::class, 'verified_by');
    }
}
