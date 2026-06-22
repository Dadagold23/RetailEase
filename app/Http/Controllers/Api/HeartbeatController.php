<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class HeartbeatController extends Controller
{
    public function store(Request $request)
    {
        $device = $request->attributes->get('device');

        $validated = $request->validate([
            'app_version' => ['nullable', 'string'],
            'ip_address' => ['nullable', 'string'],
            'mac_address' => ['nullable', 'string'],
        ]);

        $device->update([
            'app_version' => $validated['app_version'] ?? $device->app_version,
            'ip_address' => $validated['ip_address'] ?? $device->ip_address,
            'mac_address' => $validated['mac_address'] ?? $device->mac_address,
            'last_seen_at' => now(),
        ]);

        \App\Models\SyncLog::create([
            'tenant_id' => $device->tenant_id,
            'store_id' => $device->store_id,
            'device_id' => $device->id,
            'sync_type' => 'heartbeat',
            'request_payload' => json_encode($request->all()),
            'response_payload' => json_encode(['status' => true]),
            'status' => 'success',
            'synced_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Heartbeat received successfully.',
        ]);
    }    
}
