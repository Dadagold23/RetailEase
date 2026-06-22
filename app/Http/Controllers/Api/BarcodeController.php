<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class BarcodeController extends Controller
{
    public function search(Request $request)
    {
        $validated = $request->validate([
            'barcode' => ['required', 'string'],
            'tenant_id' => ['required', 'exists:tenants,id'],
        ]);

        $product = Product::where('tenant_id', $validated['tenant_id'])
            ->where('barcode', $validated['barcode'])
            ->where('status', 'active')
            ->first();

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $product,
        ]);
    }
}
