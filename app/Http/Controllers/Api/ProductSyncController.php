<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductSyncController extends Controller
{
    public function index(Request $request)
    {
        $device = $request->attributes->get('device');

        $products = \App\Models\Product::with('category')
            ->where('tenant_id', $device->tenant_id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $products,
        ]);

        $products = Product::with('category')
            ->where('tenant_id', $device->tenant_id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $products,
        ]);
    }
}