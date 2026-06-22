<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RetailTransaction;

class ReceiptController extends Controller
{
    public function show(RetailTransaction $transaction)
    {
        $transaction->load(['store', 'device', 'cashier', 'items']);

        return response()->json([
            'status' => true,
            'data' => [
                'reference' => $transaction->transaction_ref,
                'store' => $transaction->store?->name,
                'device' => $transaction->device?->device_name,
                'cashier' => $transaction->cashier?->name,
                'subtotal' => $transaction->subtotal,
                'tax_amount' => $transaction->tax_amount,
                'discount_amount' => $transaction->discount_amount,
                'total_amount' => $transaction->total_amount,
                'payment_method' => $transaction->payment_method,
                'transacted_at' => $transaction->transacted_at,
                'items' => $transaction->items,
            ],
        ]);
    }
}
