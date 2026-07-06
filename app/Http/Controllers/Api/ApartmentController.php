<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use Illuminate\Http\Request;

class ApartmentController extends Controller
{
    public function index()
    {
        $apartments = Apartment::all();
        return response()->json($apartments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer',
            'price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'amenities' => 'nullable|array',
            'imageUrl' => 'nullable|string',
        ]);

        $apartment = Apartment::create($validated);
        return response()->json($apartment, 201);
    }

    public function show(Apartment $apartment)
    {
        return response()->json($apartment);
    }

    public function update(Request $request, Apartment $apartment)
    {
        $apartment->update($request->all());
        return response()->json($apartment);
    }

    public function destroy(Apartment $apartment)
    {
        $apartment->delete();
        return response()->json(null, 204);
    }
}
