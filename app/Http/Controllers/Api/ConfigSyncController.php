<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Models\Device;

class ConfigSyncController extends Controller
{
    public function show(\Illuminate\Http\Request $request)
    {
        $device = $request->attributes->get('device');

        $configs = \App\Models\Configuration::where('tenant_id', $device->tenant_id)
            ->where(function ($query) use ($device) {
                $query->whereNull('store_id')
                    ->orWhere('store_id', $device->store_id);
            })
            ->where('status', 'active')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $configs,
        ]);
    }

}
