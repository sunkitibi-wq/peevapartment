<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoomCondition;
use Illuminate\Http\Request;

class RoomConditionController extends Controller
{
    public function index()
    {
        return response()->json(RoomCondition::all());
    }

    public function store(Request $request)
    {
        return response()->json(RoomCondition::create($request->all()), 201);
    }

    public function show($id)
    {
        return response()->json(RoomCondition::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = RoomCondition::findOrFail($id);
        $item->update($request->except('supplies_used'));

        if ($request->has('supplies_used') && is_array($request->supplies_used) && $request->condition === 'Cleaned') {
            foreach ($request->supplies_used as $supply) {
                if (isset($supply['name']) && isset($supply['quantity'])) {
                    \App\Models\InventoryItem::deductAutomated(
                        $item->tenant_id,
                        $supply['name'],
                        $supply['quantity'],
                        "Housekeeping - Room {$item->room_number}",
                        "Automated deduction for Housekeeping"
                    );
                }
            }
        }

        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = RoomCondition::findOrFail($id);
        $item->delete();
        return response()->json(null, 204);
    }
}
