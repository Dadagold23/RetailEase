@extends('layouts.admin')

@section('title', 'Stock Adjustments')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">Stock Adjustments</h3>
    <a href="{{ route('admin.stock-adjustments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Adjustment</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Product</th>
                <th class="p-3 text-left">Type</th>
                <th class="p-3 text-left">Qty</th>
                <th class="p-3 text-left">Old</th>
                <th class="p-3 text-left">New</th>
                <th class="p-3 text-left">User</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($adjustments as $adjustment)
                <tr class="border-t">
                    <td class="p-3">{{ $adjustment->product->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ ucfirst($adjustment->adjustment_type) }}</td>
                    <td class="p-3">{{ $adjustment->quantity }}</td>
                    <td class="p-3">{{ $adjustment->old_quantity }}</td>
                    <td class="p-3">{{ $adjustment->new_quantity }}</td>
                    <td class="p-3">{{ $adjustment->user->name ?? 'N/A' }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.stock-adjustments.show', $adjustment) }}" class="text-blue-600">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">No stock adjustments found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $adjustments->links() }}</div>
@endsection
