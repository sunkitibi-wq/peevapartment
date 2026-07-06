<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffRole extends TenantModel
{
    use HasFactory;

    protected $fillable = ['name', 'permissions'];

    protected $casts = ['permissions' => 'array'];
}
