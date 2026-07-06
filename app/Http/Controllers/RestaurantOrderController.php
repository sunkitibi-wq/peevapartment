<?php

namespace App\Http\Controllers;

use App\Models\RestaurantOrder;
use Illuminate\Http\Request;

class RestaurantOrderController extends Controller
{
    public function index()
    {
        return response()->json(RestaurantOrder::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_number' => 'nullable',
            'table_number' => 'nullable',
            'items' => 'nullable',
            'status' => 'nullable',
            'total_amount' => 'nullable',
        ]);

        $item = RestaurantOrder::create($data);

        // Automate Inventory Deduction
        if (!empty($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $orderItem) {
                if (isset($orderItem['name']) && isset($orderItem['quantity'])) {
                    \App\Models\InventoryItem::deductAutomated(
                        $item->tenant_id,
                        $orderItem['name'],
                        $orderItem['quantity'],
                        "Restaurant Order #{$item->id}",
                        "Automated deduction for Restaurant Order"
                    );
                }
            }
        }

        return response()->json($item, 201);
    }

    public function show(RestaurantOrder $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, RestaurantOrder $item)
    {
        $data = $request->validate([
            'room_number' => 'nullable',
            'table_number' => 'nullable',
            'items' => 'nullable',
            'status' => 'nullable',
            'total_amount' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(RestaurantOrder $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
