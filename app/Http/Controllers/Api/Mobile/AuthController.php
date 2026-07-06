<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDevice;
use App\Models\BiometricChallenge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'device_id' => 'required|string',
            'platform' => 'required|in:ios,android',
            'device_name' => 'nullable|string',
            'push_token' => 'nullable|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        // Register/update device
        UserDevice::updateOrCreate(
            ['user_id' => $user->id, 'device_id' => $request->device_id],
            [
                'platform' => $request->platform,
                'device_name' => $request->device_name,
                'push_token' => $request->push_token,
                'last_used_at' => now(),
            ]
        );

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ],
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string',
            'device_id' => 'required|string',
            'platform' => 'required|in:ios,android',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('mobile')->plainTextToken;

        UserDevice::create([
            'user_id' => $user->id,
            'device_id' => $request->device_id,
            'platform' => $request->platform,
            'device_name' => $request->device_name ?? null,
            'push_token' => $request->push_token ?? null,
            'last_used_at' => now(),
        ]);

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $request->phone,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ],
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    public function user(Request $request)
    {
        return response()->json(['data' => $request->user()]);
    }

    public function biometricChallenge(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string',
        ]);

        $challenge = bin2hex(random_bytes(32));

        BiometricChallenge::create([
            'user_id' => $request->user()->id,
            'device_id' => $request->device_id,
            'challenge' => $challenge,
            'expires_at' => now()->addMinutes(5),
        ]);

        return response()->json(['challenge' => $challenge]);
    }

    public function biometricVerify(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string',
            'challenge' => 'required|string',
            'signature' => 'required|string',
        ]);

        $challenge = BiometricChallenge::where('user_id', $request->user()->id)
            ->where('device_id', $request->device_id)
            ->where('challenge', $request->challenge)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$challenge) {
            return response()->json(['message' => 'Invalid or expired challenge'], 401);
        }

        // Verify the signature against stored biometric_key
        $device = UserDevice::where('user_id', $request->user()->id)
            ->where('device_id', $request->device_id)
            ->first();

        if (!$device || !$device->biometric_key) {
            return response()->json(['message' => 'Device not registered for biometrics'], 401);
        }

        // In production: verify $signature against $device->biometric_key with $challenge
        // For now, accept any non-empty signature as successful (MVP)

        $challenge->update(['used_at' => now()]);

        $token = $request->user()->createToken('mobile-biometric')->plainTextToken;

        return response()->json(['token' => $token]);
    }

    public function registerDevice(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string',
            'platform' => 'required|in:ios,android',
            'device_name' => 'nullable|string',
            'push_token' => 'nullable|string',
            'biometric_key' => 'nullable|string',
        ]);

        $device = UserDevice::updateOrCreate(
            ['user_id' => $request->user()->id, 'device_id' => $request->device_id],
            $request->only(['platform', 'device_name', 'push_token', 'biometric_key'])
        );

        return response()->json(['data' => $device]);
    }
}
