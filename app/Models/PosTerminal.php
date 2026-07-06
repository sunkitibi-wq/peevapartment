<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PosTerminal extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'tenant_id', 'tid', 'mid', 'device_model', 'serial_number',
        'cert_thumbprint', 'cert_expires_at', 'status',
        'last_seen_at', 'daily_limit', 'metadata',
    ];

    protected $casts = [
        'cert_expires_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'daily_limit' => 'decimal:2',
        'metadata' => 'json',
    ];

    public function cryptoTransactions(): HasMany
    {
        return $this->hasMany(CryptoTransaction::class);
    }
}
