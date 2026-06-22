<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class DeviceAuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'device_code' => ['required', 'string'],
            'api_key' => ['required', 'string'],
        ]);

        $device = Device::where('device_code', $validated['device_code'])
            ->where('api_key', $validated['api_key'])
            ->where('status', 'active')
            ->first();

        if (!$device) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid device credentials.',
            ], 401);
        }

        return response()->json([
            'status' => true,
            'message' => 'Device authenticated successfully.',
            'data' => [
                'device_id' => $device->id,
                'tenant_id' => $device->tenant_id,
                'store_id' => $device->store_id,
                'device_type' => $device->device_type,
            ],
        ]);
    }
}

$plainToken = \Illuminate\Support\Str::random(64);

$deviceToken = $device->tokens()->create([
    'name' => 'device-session',
    'token_hash' => \Illuminate\Support\Facades\Hash::make($plainToken),
    'expires_at' => now()->addDays(30),
    'is_active' => true,
]);

return response()->json([
    'status' => true,
    'message' => 'Device authenticated successfully.',
    'data' => [
        'device_id' => $device->id,
        'tenant_id' => $device->tenant_id,
        'store_id' => $device->store_id,
        'access_token' => $plainToken,
        'token_type' => 'Bearer',
    ],
]);

