<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class HelpdeskTicket extends TenantModel
{
    use HasFactory;

    protected $fillable = ['guestName', 'guestEmail', 'subject', 'category', 'status', 'date', 'messages'];

    protected $casts = ['date' => 'datetime', 'messages' => 'array'];
}
