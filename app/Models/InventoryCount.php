<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\TenantModel;

class InventoryCount extends TenantModel
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'item_id', 'counted_by', 'expected_qty', 'actual_qty',
        'variance', 'notes', 'counted_at', 'tenant_id',
    ];

    protected $casts = [
        'expected_qty' => 'integer',
        'actual_qty' => 'integer',
        'variance' => 'integer',
        'counted_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }

    public function counter()
    {
        return $this->belongsTo(StaffAccount::class, 'counted_by');
    }
}
