<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CryptoWallet extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'tenant_id', 'wallet_address', 'chain', 'label',
        'daily_limit_usd', 'status',
    ];

    protected $casts = [
        'daily_limit_usd' => 'decimal:2',
    ];
}
