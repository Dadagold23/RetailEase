@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">Purchase Orders</h3>
    <a href="{{ route('admin.purchase-orders.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Purchase Order</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">PO Number</th>
                <div>
                    <label class="block mb-1 font-medium">Supplier</label>
                    <select name="supplier_id" class="w-full border rounded px-3 py-2">
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <th class="p-3 text-left">Store</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Date</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchaseOrders as $purchaseOrder)
                <tr class="border-t">
                    <td class="p-3">{{ $purchaseOrder->po_number }}</td>
                    <td class="p-3">{{ $purchaseOrder->supplier_name }}</td>
                    <td class="p-3">{{ $purchaseOrder->store->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ number_format($purchaseOrder->total_amount, 2) }}</td>
                    <td class="p-3">{{ ucfirst($purchaseOrder->status) }}</td>
                    <td class="p-3">{{ $purchaseOrder->order_date?->format('Y-m-d') ?? 'N/A' }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.purchase-orders.show', $purchaseOrder) }}" class="text-blue-600">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">No purchase orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $purchaseOrders->links() }}</div>
@endsection
