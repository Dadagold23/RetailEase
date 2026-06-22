@extends('layouts.admin')

@section('title', 'Transactions')

@section('content')
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Reference</th>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Store</th>
                <th class="p-3 text-left">Device</th>
                <th class="p-3 text-left">Type</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Date</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr class="border-t">
                    <td class="p-3">{{ $transaction->transaction_ref }}</td>
                    <td class="p-3">{{ $transaction->tenant->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $transaction->store->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $transaction->device->device_name ?? 'N/A' }}</td>
                    <td class="p-3">{{ ucfirst($transaction->transaction_type) }}</td>
                    <td class="p-3">{{ number_format($transaction->total_amount, 2) }}</td>
                    <td class="p-3">{{ $transaction->transacted_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.transactions.show', $transaction) }}" class="text-blue-600">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-4 text-center text-gray-500">No transactions found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $transactions->links() }}</div>
@endsection
