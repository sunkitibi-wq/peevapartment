<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CryptoTransaction extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'tenant_id', 'pos_terminal_id', 'payment_id',
        'fiat_amount', 'fiat_currency', 'crypto_amount', 'crypto_currency',
        'conversion_rate', 'conversion_fee', 'destination_wallet',
        'blockchain_tx_hash', 'blockchain_status', 'oracle_tx_ref',
        'status', 'metadata',
    ];

    protected $casts = [
        'fiat_amount' => 'decimal:2',
        'crypto_amount' => 'decimal:8',
        'conversion_rate' => 'decimal:8',
        'conversion_fee' => 'decimal:2',
        'metadata' => 'json',
    ];

    public function posTerminal(): BelongsTo
    {
        return $this->belongsTo(PosTerminal::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
