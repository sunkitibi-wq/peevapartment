<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PoolVisitor extends TenantModel
{
    use HasFactory;

    protected $fillable = ['guest_name', 'room_number', 'entry_time', 'exit_time'];

    protected $casts = ['entry_time' => 'datetime', 'exit_time' => 'datetime'];
}
