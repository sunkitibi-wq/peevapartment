<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PayrollLog;
use Illuminate\Http\Request;

class PayrollLogController extends Controller
{
    public function index()
    {
        return response()->json(PayrollLog::all());
    }

    public function store(Request $request)
    {
        return response()->json(PayrollLog::create($request->all()), 201);
    }

    public function show($id)
    {
        return response()->json(PayrollLog::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = PayrollLog::findOrFail($id);
        $item->update($request->all());
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = PayrollLog::findOrFail($id);
        $item->delete();
        return response()->json(null, 204);
    }
}
