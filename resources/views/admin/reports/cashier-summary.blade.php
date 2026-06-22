@extends('layouts.admin')

@section('title', 'Cashier Sales Summary')

@section('content')
<x-admin.breadcrumbs :items="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Reports', 'url' => route('admin.reports.dashboard')],
    ['label' => 'Cashier Summary']
]" />

<x-admin.page-header
    title="Cashier Sales Summary"
    subtitle="Review cashier performance by store and business date."
/>

<form method="GET" action="{{ route('admin.reports.cashier-summary') }}">
    <x-admin.filter-bar>
        <div>
            <label class="block mb-1 font-medium text-slate-700">Date</label>
            <input type="date" name="date" value="{{ $date }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div class="flex items-end gap-2">
            <x-admin.button-primary type="submit">Filter</x-admin.button-primary>
        </div>
    </x-admin.filter-bar>
</form>

@if($summary->count())
    <x-admin.table>
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Cashier</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Store</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Transactions</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Sales Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summary as $row)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $row->cashier->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $row->store->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">
                        <x-admin.badge color="blue">{{ $row->total_transactions }}</x-admin.badge>
                    </td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ number_format($row->total_sales, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table>
@else
    <x-admin.empty-state
        title="No cashier summary found"
        message="No sales summary is available for the selected date."
    />
@endif
@endsection
