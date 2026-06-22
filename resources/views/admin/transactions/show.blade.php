@extends('layouts.admin')

@section('title', 'Transaction Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <p><strong>Reference:</strong> {{ $transaction->transaction_ref }}</p>
        <p><strong>Type:</strong> {{ ucfirst($transaction->transaction_type) }}</p>
        <p><strong>Tenant:</strong> {{ $transaction->tenant->name ?? 'N/A' }}</p>
        <p><strong>Store:</strong> {{ $transaction->store->name ?? 'N/A' }}</p>
        <p><strong>Device:</strong> {{ $transaction->device->device_name ?? 'N/A' }}</p>
        <p><strong>Cashier:</strong> {{ $transaction->cashier->name ?? 'N/A' }}</p>
        <p><strong>Subtotal:</strong> {{ number_format($transaction->subtotal, 2) }}</p>
        <p><strong>Tax:</strong> {{ number_format($transaction->tax_amount, 2) }}</p>
        <p><strong>Discount:</strong> {{ number_format($transaction->discount_amount, 2) }}</p>
        <p><strong>Total:</strong> {{ number_format($transaction->total_amount, 2) }}</p>
        <p><strong>Payment Method:</strong> {{ $transaction->payment_method ?? 'N/A' }}</p>
        <p><strong>Date:</strong> {{ $transaction->transacted_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</p>
    </div>

    <div>
        <h3 class="font-semibold mb-2">Items</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Product</th>
                        <th class="p-3 text-left">Qty</th>
                        <th class="p-3 text-left">Unit Price</th>
                        <th class="p-3 text-left">Tax</th>
                        <th class="p-3 text-left">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->items as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->product_name }}</td>
                            <td class="p-3">{{ $item->qty }}</td>
                            <td class="p-3">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="p-3">{{ number_format($item->tax_amount, 2) }}</td>
                            <td class="p-3">{{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
