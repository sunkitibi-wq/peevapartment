<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class CommNotification extends TenantModel
{
    use HasFactory;

    protected $fillable = ['type', 'message', 'targetEmail', 'isAdmin', 'read', 'date', 'relatedId'];

    protected $casts = ['isAdmin' => 'boolean', 'read' => 'boolean', 'date' => 'datetime'];
}
