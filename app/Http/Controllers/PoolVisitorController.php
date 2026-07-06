<?php

namespace App\Http\Controllers;

use App\Models\PoolVisitor;
use Illuminate\Http\Request;

class PoolVisitorController extends Controller
{
    public function index()
    {
        return response()->json(PoolVisitor::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'guest_name' => 'nullable',
            'room_number' => 'nullable',
            'entry_time' => 'nullable',
            'exit_time' => 'nullable',
        ]);

        $item = PoolVisitor::create($data);
        return response()->json($item, 201);
    }

    public function show(PoolVisitor $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, PoolVisitor $item)
    {
        $data = $request->validate([
            'guest_name' => 'nullable',
            'room_number' => 'nullable',
            'entry_time' => 'nullable',
            'exit_time' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(PoolVisitor $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
