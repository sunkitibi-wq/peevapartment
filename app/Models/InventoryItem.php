<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\TenantModel;

class InventoryItem extends TenantModel
{
    use HasUuids;

    protected $fillable = [
        'name', 'category', 'sku', 'unit', 'quantity', 'min_threshold',
        'max_threshold', 'unit_cost', 'location', 'last_counted_at',
        'last_restocked_at', 'tenant_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'min_threshold' => 'integer',
        'max_threshold' => 'integer',
        'unit_cost' => 'decimal:2',
        'last_counted_at' => 'datetime',
        'last_restocked_at' => 'datetime',
    ];

    public function counts()
    {
        return $this->hasMany(InventoryCount::class, 'item_id');
    }

    public static function deductAutomated($tenantId, $itemName, $quantity, $reference, $notes)
    {
        $item = self::where('tenant_id', $tenantId)
            ->where('name', 'like', '%' . $itemName . '%')
            ->first();

        if ($item && $item->quantity >= $quantity) {
            $item->quantity -= $quantity;
            $item->save();

            \App\Models\InventoryTransaction::create([
                'tenant_id' => $tenantId,
                'inventory_item_id' => $item->id,
                'type' => 'OUT',
                'quantity' => $quantity,
                'notes' => $notes,
                'reference' => $reference,
                'recorded_by' => 'System Automation',
            ]);

            if ($item->quantity <= $item->min_threshold) {
                \App\Models\CommNotification::create([
                    'tenant_id' => $tenantId,
                    'type' => 'inventory_alert',
                    'message' => "Low Stock Alert: {$item->name} has dropped to {$item->quantity} {$item->unit}. Please restock.",
                    'isAdmin' => true,
                    'read' => false,
                    'date' => now(),
                ]);
            }
        }
    }
}
