<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\PushNotification;
use App\Models\NotificationPreference;
use Illuminate\Http\Request;

class PushNotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = PushNotification::where('user_id', auth()->id())
            ->orderBy('sent_at', 'desc')
            ->paginate($request->per_page ?? 20);

        return response()->json(['data' => $notifications]);
    }

    public function unreadCount()
    {
        $count = PushNotification::where('user_id', auth()->id())
            ->where('read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function markRead(Request $request, PushNotification $pushNotification)
    {
        $pushNotification->update([
            'read' => true,
            'read_at' => now(),
        ]);

        return response()->json(['data' => $pushNotification]);
    }

    public function markAllRead()
    {
        PushNotification::where('user_id', auth()->id())
            ->where('read', false)
            ->update(['read' => true, 'read_at' => now()]);

        return response()->json(['message' => 'All marked as read']);
    }

    public function preferences()
    {
        $prefs = NotificationPreference::firstOrCreate(
            ['user_id' => auth()->id(), 'user_type' => 'guest'],
            ['push_enabled' => true, 'email_enabled' => true, 'sms_enabled' => false]
        );

        return response()->json(['data' => $prefs]);
    }

    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'push_enabled' => 'nullable|boolean',
            'email_enabled' => 'nullable|boolean',
            'sms_enabled' => 'nullable|boolean',
            'quiet_hours_start' => 'nullable|date_format:H:i',
            'quiet_hours_end' => 'nullable|date_format:H:i',
            'preferences' => 'nullable|array',
        ]);

        $prefs = NotificationPreference::updateOrCreate(
            ['user_id' => auth()->id(), 'user_type' => 'guest'],
            $validated
        );

        return response()->json(['data' => $prefs]);
    }
}
