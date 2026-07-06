<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PreRegistration;
use Illuminate\Http\Request;

class PreRegistrationController extends Controller
{
    public function index()
    {
        return response()->json(PreRegistration::all());
    }

    public function store(Request $request)
    {
        return response()->json(PreRegistration::create($request->all()), 201);
    }

    public function show($id)
    {
        return response()->json(PreRegistration::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = PreRegistration::findOrFail($id);
        $item->update($request->all());
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = PreRegistration::findOrFail($id);
        $item->delete();
        return response()->json(null, 204);
    }
}
