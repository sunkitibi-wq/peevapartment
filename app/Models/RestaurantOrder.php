<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class RestaurantOrder extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'room_number', 'table_number', 'items', 'status', 'total_amount',
        'payment_status', 'payment_reference', 'paid_at',
    ];

    protected $casts = [
        'items' => 'array',
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];
}
