@extends('layouts.admin')

@section('title', 'Purchase Order Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <p><strong>PO Number:</strong> {{ $purchaseOrder->po_number }}</p>
        <p><strong>Supplier:</strong> {{ $purchaseOrder->supplier_name }}</p>
        <p><strong>Status:</strong> {{ ucfirst($purchaseOrder->status) }}</p>
        <p><strong>Store:</strong> {{ $purchaseOrder->store->name ?? 'N/A' }}</p>
        <p><strong>Order Date:</strong> {{ $purchaseOrder->order_date?->format('Y-m-d') ?? 'N/A' }}</p>
        <p><strong>Received Date:</strong> {{ $purchaseOrder->received_date?->format('Y-m-d') ?? 'N/A' }}</p>
        <p><strong>Total:</strong> {{ number_format($purchaseOrder->total_amount, 2) }}</p>
        <p><strong>Created By:</strong> {{ $purchaseOrder->user->name ?? 'N/A' }}</p>
    </div>

    <div>
        <h4 class="font-semibold mb-2">Items</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Product</th>
                        <th class="p-3 text-left">Qty</th>
                        <th class="p-3 text-left">Unit Cost</th>
                        <th class="p-3 text-left">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseOrder->items as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->product_name }}</td>
                            <td class="p-3">{{ $item->qty }}</td>
                            <td class="p-3">{{ number_format($item->unit_cost, 2) }}</td>
                            <td class="p-3">{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($purchaseOrder->status !== 'received')
        <form method="POST" action="{{ route('admin.purchase-orders.receive', $purchaseOrder) }}">
            @csrf
            <button class="bg-green-600 text-white px-4 py-2 rounded">Mark as Received</button>
        </form>
    @endif
</div>
@endsection
