<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Product;
use App\Models\RetailTransaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionSyncController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code' => ['required', 'string'],
            'api_key' => ['required', 'string'],
            'transaction_ref' => ['required', 'string'],
            'transaction_type' => ['required', 'in:sale,refund,void'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string'],
            'payment_status' => ['nullable', 'string'],
            'transacted_at' => ['nullable', 'date'],
            'cashier_id' => ['nullable', 'exists:users,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'exists:products,id'],
            'items.*.product_name' => ['required', 'string'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.tax_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.total_price' => ['required', 'numeric', 'min:0'],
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

        $existing = RetailTransaction::where('transaction_ref', $validated['transaction_ref'])->first();
        if ($existing) {
            return response()->json([
                'status' => true,
                'message' => 'Transaction already synced.',
                'transaction_id' => $existing->id,
            ]);
        }

        DB::transaction(function () use ($validated, $device, &$transaction) {
            $transaction = RetailTransaction::create([
                'tenant_id' => $device->tenant_id,
                'store_id' => $device->store_id,
                'device_id' => $device->id,
                'cashier_id' => $validated['cashier_id'] ?? null,
                'transaction_ref' => $validated['transaction_ref'],
                'transaction_type' => $validated['transaction_type'],
                'subtotal' => $validated['subtotal'],
                'tax_amount' => $validated['tax_amount'] ?? 0,
                'discount_amount' => $validated['discount_amount'] ?? 0,
                'total_amount' => $validated['total_amount'],
                'payment_method' => $validated['payment_method'] ?? null,
                'payment_status' => $validated['payment_status'] ?? 'paid',
                'sync_status' => 'synced',
                'payload_json' => $validated,
                'transacted_at' => $validated['transacted_at'] ?? now(),
            ]);

            foreach ($validated['items'] as $item) {
                TransactionItem::create([
                    'retail_transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'] ?? null,
                    'product_name' => $item['product_name'],
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'tax_amount' => $item['tax_amount'] ?? 0,
                    'total_price' => $item['total_price'],
                ]);

                if (
                    $validated['transaction_type'] === 'sale' &&
                    !empty($item['product_id'])
                ) {
                    $product = Product::where('id', $item['product_id'])
                        ->where('tenant_id', $device->tenant_id)
                        ->lockForUpdate()
                        ->first();
                    
                    if ($product) {
                        $newQty = max(0, $product->stock_qty - (int) $item['qty']);
                        $product->update(['stock_qty' => $newQty]);
                    }
                }
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'Transaction synced successfully.',
            'transaction_id' => $transaction->id,
        ]);
    }
}
