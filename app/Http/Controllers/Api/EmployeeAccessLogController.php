<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmployeeAccessLog;
use Illuminate\Http\Request;

class EmployeeAccessLogController extends Controller
{
    public function index()
    {
        return response()->json(EmployeeAccessLog::all());
    }

    public function store(Request $request)
    {
        return response()->json(EmployeeAccessLog::create($request->all()), 201);
    }

    public function show($id)
    {
        return response()->json(EmployeeAccessLog::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = EmployeeAccessLog::findOrFail($id);
        $item->update($request->all());
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = EmployeeAccessLog::findOrFail($id);
        $item->delete();
        return response()->json(null, 204);
    }
}
