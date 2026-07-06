<?php

namespace App\Http\Controllers;

use App\Models\StaffRole;
use Illuminate\Http\Request;

class StaffRoleController extends Controller
{
    public function index()
    {
        return response()->json(StaffRole::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable',
            'permissions' => 'nullable',
        ]);

        $item = StaffRole::create($data);
        return response()->json($item, 201);
    }

    public function show(StaffRole $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, StaffRole $item)
    {
        $data = $request->validate([
            'name' => 'nullable',
            'permissions' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(StaffRole $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
