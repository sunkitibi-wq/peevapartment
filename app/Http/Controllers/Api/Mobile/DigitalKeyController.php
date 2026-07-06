<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\DigitalKey;
use App\Models\DigitalKeyAccessLog;
use Illuminate\Http\Request;

class DigitalKeyController extends Controller
{
    public function index(Request $request)
    {
        $keys = DigitalKey::where('booking_id', $request->booking_id)->get();
        return response()->json(['data' => $keys]);
    }

    public function show(DigitalKey $digitalKey)
    {
        return response()->json(['data' => $digitalKey]);
    }

    public function sync(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'device_id' => 'required|string',
        ]);

        $keys = DigitalKey::where('booking_id', $request->booking_id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->get();

        // Update last_synced_at
        DigitalKey::whereIn('id', $keys->pluck('id'))->update([
            'last_synced_at' => now(),
        ]);

        return response()->json(['data' => $keys]);
    }

    public function accessLog(Request $request)
    {
        $request->validate([
            'digital_key_id' => 'required|exists:digital_keys,id',
            'method' => 'required|in:ble,nfc,qr,manual',
            'granted' => 'required|boolean',
            'reason' => 'nullable|string',
            'device_id' => 'nullable|string',
        ]);

        $log = DigitalKeyAccessLog::create($request->all());

        return response()->json(['data' => $log], 201);
    }
}
