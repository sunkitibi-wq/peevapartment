<?php

namespace App\Http\Controllers;

use App\Models\StaffAccount;
use Illuminate\Http\Request;

class StaffAccountController extends Controller
{
    public function index()
    {
        return response()->json(StaffAccount::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable',
            'email' => 'nullable',
            'role' => 'nullable',
            'phone' => 'nullable',
            'password_hash' => 'nullable',
            'is_active' => 'nullable',
        ]);

        $item = StaffAccount::create($data);
        return response()->json($item, 201);
    }

    public function show(StaffAccount $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, StaffAccount $item)
    {
        $data = $request->validate([
            'name' => 'nullable',
            'email' => 'nullable',
            'role' => 'nullable',
            'phone' => 'nullable',
            'password_hash' => 'nullable',
            'is_active' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(StaffAccount $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
