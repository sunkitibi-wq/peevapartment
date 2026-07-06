<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    public function index()
    {
        return response()->json(LoginLog::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'nullable',
            'role' => 'nullable',
            'status' => 'nullable',
            'ip_address' => 'nullable',
            'logged_at' => 'nullable',
        ]);

        $item = LoginLog::create($data);
        return response()->json($item, 201);
    }

    public function show(LoginLog $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, LoginLog $item)
    {
        $data = $request->validate([
            'email' => 'nullable',
            'role' => 'nullable',
            'status' => 'nullable',
            'ip_address' => 'nullable',
            'logged_at' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(LoginLog $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
