<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\GuestReview;
use Illuminate\Http\Request;

class GuestReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = GuestReview::where('guest_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $reviews]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'overall_rating' => 'required|integer|min:1|max:5',
            'cleanliness' => 'required|integer|min:1|max:5',
            'comfort' => 'required|integer|min:1|max:5',
            'staff_rating' => 'required|integer|min:1|max:5',
            'value' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'is_anonymous' => 'nullable|boolean',
        ]);

        $validated['guest_id'] = auth()->id();

        $review = GuestReview::create($validated);

        return response()->json(['data' => $review], 201);
    }

    public function show(GuestReview $guestReview)
    {
        return response()->json(['data' => $guestReview]);
    }
}
