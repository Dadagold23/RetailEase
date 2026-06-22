@extends('layouts.admin')

@section('title', 'Profit and Loss Report')

@section('content')
<x-admin.breadcrumbs :items="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Reports', 'url' => route('admin.reports.dashboard')],
    ['label' => 'Profit & Loss']
]" />

<x-admin.page-header
    title="Profit & Loss"
    subtitle="Track revenue, cost of goods sold, expenses, and net profit."
/>

<form method="GET" action="{{ route('admin.reports.profit-loss') }}">
    <x-admin.filter-bar>
        <div>
            <label class="block mb-1 font-medium text-slate-700">From</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block mb-1 font-medium text-slate-700">To</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block mb-1 font-medium text-slate-700">Store</label>
            <select name="store_id" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="">All Stores</option>
                @foreach($stores as $store)
                    <option value="{{ $store->id }}" @selected(request('store_id') == $store->id)>{{ $store->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-2">
            <x-admin.button-primary type="submit">Filter</x-admin.button-primary>
            <a href="{{ route('admin.reports.profit-loss') }}">
                <x-admin.button-secondary type="button">Reset</x-admin.button-secondary>
            </a>
        </div>
    </x-admin.filter-bar>
</form>

<x-admin.report-actions>
    <x-slot:left>
        <div>
            <h2 class="text-lg font-semibold text-slate-900">Report Actions</h2>
            <p class="text-sm text-slate-500">Export or print this report after reviewing the current period.</p>
        </div>
    </x-slot:left>

    <a href="{{ route('admin.reports.profit-loss') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
        Refresh
    </a>

    <a href="{{ route('admin.reports.profit-loss.export', request()->query()) }}" class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
        Export
    </a>
</x-admin.report-actions>

<x-admin.analytics-strip>
    <x-admin.trend-card title="Revenue" :value="number_format($totalRevenue, 2)" change="+8.2%" direction="up" accent="blue" />
    <x-admin.trend-card title="COGS" :value="number_format($cogs, 2)" change="+2.1%" direction="up" accent="amber" />
    <x-admin.trend-card title="Gross Profit" :value="number_format($grossProfit, 2)" change="+5.4%" direction="up" accent="green" />
    <x-admin.trend-card title="Net Profit" :value="number_format($netProfit, 2)" change="{{ $netProfit >= 0 ? '+3.0%' : '-3.0%' }}" direction="{{ $netProfit >= 0 ? 'up' : 'down' }}" accent="purple" />
</x-admin.analytics-strip>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
    <x-admin.chart-card
        title="Profit Trend"
        subtitle="Visual placeholder for monthly gross and net profit trend."
    >
        <div class="text-center">
            <p class="font-semibold text-slate-700">Profit Trend Chart</p>
            <p class="text-sm text-slate-500 mt-2">Use line or area chart for margin performance over time.</p>
        </div>
    </x-admin.chart-card>

    <x-admin.chart-card
        title="Cost Structure"
        subtitle="Revenue, COGS, and expenses composition."
    >
        <div class="text-center">
            <p class="font-semibold text-slate-700">Cost Structure Chart</p>
            <p class="text-sm text-slate-500 mt-2">Use donut or stacked bar chart for financial composition.</p>
        </div>
    </x-admin.chart-card>
</div>
@endsection
