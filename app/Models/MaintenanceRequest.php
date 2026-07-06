<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\TenantModel;

class MaintenanceRequest extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'reported_by', 'assigned_to', 'room_number', 'public_area', 'category',
        'description', 'priority', 'status', 'before_photos', 'after_photos',
        'parts_used', 'estimated_cost', 'actual_cost', 'reported_at',
        'assigned_at', 'resolved_at', 'tenant_id',
    ];

    protected $casts = [
        'before_photos' => 'array',
        'after_photos' => 'array',
        'parts_used' => 'array',
        'estimated_cost' => 'decimal:2',
        'actual_cost' => 'decimal:2',
        'reported_at' => 'datetime',
        'assigned_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function reporter()
    {
        return $this->belongsTo(StaffAccount::class, 'reported_by');
    }

    public function assignee()
    {
        return $this->belongsTo(StaffAccount::class, 'assigned_to');
    }
}
