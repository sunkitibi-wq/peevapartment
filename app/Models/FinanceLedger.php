<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinanceLedger extends TenantModel
{
    use HasFactory;

    protected $fillable = ['month', 'revenue', 'expense', 'profit'];

    protected $casts = ['revenue' => 'decimal:2', 'expense' => 'decimal:2', 'profit' => 'decimal:2'];
}
