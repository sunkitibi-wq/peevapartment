<?php

namespace App\Models;

class StaffJob extends TenantModel
{
    protected $fillable = [
        'title',
        'description',
        'department',
        'priority',
        'assignedTo',
        'status',
        'notes',
        'createdBy',
    ];
}
