<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(InventoryItem::orderBy('name')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:50',
            'quantity' => 'nullable|integer',
            'min_threshold' => 'nullable|integer',
            'max_threshold' => 'nullable|integer',
            'unit_cost' => 'nullable|numeric',
            'location' => 'nullable|string|max:255',
        ]);

        if (!isset($validated['quantity'])) {
            $validated['quantity'] = 0;
        }

        $item = InventoryItem::create($validated);

        if ($validated['quantity'] > 0) {
            InventoryTransaction::create([
                'tenant_id' => $item->tenant_id,
                'inventory_item_id' => $item->id,
                'type' => 'IN',
                'quantity' => $validated['quantity'],
                'notes' => 'Initial stock',
                'recorded_by' => $request->user()->name ?? 'System',
            ]);
        }

        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = InventoryItem::with(['counts'])->findOrFail($id);
        $transactions = InventoryTransaction::where('inventory_item_id', $id)->orderBy('created_at', 'desc')->limit(50)->get();
        return response()->json(['item' => $item, 'transactions' => $transactions]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = InventoryItem::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'sku' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:50',
            'min_threshold' => 'nullable|integer',
            'max_threshold' => 'nullable|integer',
            'unit_cost' => 'nullable|numeric',
            'location' => 'nullable|string|max:255',
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = InventoryItem::findOrFail($id);
        $item->delete();

        return response()->json(null, 204);
    }

    /**
     * Record a stock transaction (IN or OUT).
     */
    public function transaction(Request $request, string $id)
    {
        $item = InventoryItem::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:IN,OUT',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'reference' => 'nullable|string',
        ]);

        if ($validated['type'] === 'OUT') {
            if ($item->quantity < $validated['quantity']) {
                return response()->json(['message' => 'Insufficient stock'], 400);
            }
            $item->quantity -= $validated['quantity'];
        } else {
            $item->quantity += $validated['quantity'];
        }

        $item->save();

        $transaction = InventoryTransaction::create([
            'tenant_id' => $item->tenant_id,
            'inventory_item_id' => $item->id,
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'],
            'reference' => $validated['reference'],
            'recorded_by' => $request->user()->name ?? 'System',
        ]);

        return response()->json(['item' => $item, 'transaction' => $transaction]);
    }
}
