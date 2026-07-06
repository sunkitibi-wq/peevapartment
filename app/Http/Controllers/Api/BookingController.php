<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Events\BookingCreated;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::orderBy('created_at', 'desc')->get();
        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guestName' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'roomType' => 'nullable|string',
            'checkIn' => 'nullable|date',
            'checkOut' => 'nullable|date',
            'status' => 'nullable|string',
            'amount' => 'nullable|numeric',
            'amountPaid' => 'nullable|numeric',
            'paymentStatus' => 'nullable|string',
            'roomId' => 'nullable|integer',
            'roomNumber' => 'nullable|string',
            'numberOfGuests' => 'nullable|integer',
            'specialRequests' => 'nullable|string',
            'source' => 'nullable|string',
            'isLocked' => 'nullable|boolean',
        ]);

        $booking = Booking::create($validated);
        
        BookingCreated::dispatch($booking);

        return response()->json($booking, 201);
    }

    public function show(Booking $booking)
    {
        return response()->json($booking);
    }

    public function update(Request $request, Booking $booking)
    {
        $booking->update($request->all());
        return response()->json($booking);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->json(null, 204);
    }
}
