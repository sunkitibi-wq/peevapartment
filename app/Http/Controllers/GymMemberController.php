<?php

namespace App\Http\Controllers;

use App\Models\GymMember;
use Illuminate\Http\Request;

class GymMemberController extends Controller
{
    public function index()
    {
        return response()->json(GymMember::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable',
            'email' => 'nullable',
            'membership_type' => 'nullable',
            'status' => 'nullable',
            'joined_at' => 'nullable',
        ]);

        $item = GymMember::create($data);
        return response()->json($item, 201);
    }

    public function show(GymMember $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, GymMember $item)
    {
        $data = $request->validate([
            'name' => 'nullable',
            'email' => 'nullable',
            'membership_type' => 'nullable',
            'status' => 'nullable',
            'joined_at' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(GymMember $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
