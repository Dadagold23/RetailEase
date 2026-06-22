@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900">
                Welcome back, {{ auth()->user()->name ?? 'User' }}
            </h1>
            <p class="mt-1 text-sm md:text-base text-slate-500">
                Monitor your retail operations, sales activity, stock movement, and business performance.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('pos.index') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                Open Web POS
            </a>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Add Product
            </a>
            <a href="{{ route('admin.customers.create') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Add Customer
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <<x-admin.analytics-strip>
    @foreach($widgets as $widget)
        <x-admin.trend-card
            :title="$widget['title']"
            :value="$widget['value']"
            change="vs last period"
            direction="up"
            accent="blue"
        >
        </x-admin.trend-card>
    @endforeach
</x-admin.analytics-strip>
If you want individual colors:
<x-admin.analytics-strip>
    <x-admin.trend-card title="Total Sales" :value="$widgets[0]['value'] ?? '0'" change="+12.4%" direction="up" accent="blue" />
    <x-admin.trend-card title="Products" :value="$widgets[1]['value'] ?? '0'" change="+3.1%" direction="up" accent="green" />
    <x-admin.trend-card title="Expenses" :value="$widgets[2]['value'] ?? '0'" change="-2.8%" direction="down" accent="amber" />
    <x-admin.trend-card title="Transactions" :value="$widgets[3]['value'] ?? '0'" change="+9.6%" direction="up" accent="purple" />
</x-admin.analytics-strip>


    <!-- Chart / Overview Area -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Sales Overview</h2>
                    <p class="text-sm text-slate-500">Daily and weekly performance placeholder for chart integration.</p>
                </div>
                <div class="flex gap-2">
                    <button class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">7 Days</button>
                    <button class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white">30 Days</button>
                </div>
            </div>

            <x-admin.chart-card
                title="Sales Overview"
                subtitle="Daily and weekly performance placeholder for chart integration."
            >
                <div class="text-center">
                    <p class="font-semibold text-slate-700">Sales Trend Chart</p>
                    <p class="text-sm text-slate-500 mt-2">Ready for revenue, transaction count, and sales volume visualization.</p>
                </div>
            </x-admin.chart-card>

            <x-admin.chart-card
                title="Revenue vs Expenses"
                subtitle="Compare incoming sales against operating costs."
                height="h-64"
            >
                <div class="text-center">
                    <p class="font-semibold text-slate-700">Revenue / Expense Chart</p>
                    <p class="text-sm text-slate-500 mt-2">Use bar or line charts for monthly performance comparison.</p>
                </div>
            </x-admin.chart-card>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Quick Actions</h2>
                    <p class="text-sm text-slate-500">Jump into core workflows.</p>
                </div>
            </div>

            <div class="space-y-3">
                <a href="{{ route('admin.products.index') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 hover:bg-slate-50 transition">
                    <span class="font-medium text-slate-700">Manage Products</span>
                    <span class="text-slate-400">→</span>
                </a>

                <a href="{{ route('admin.stock-adjustments.index') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 hover:bg-slate-50 transition">
                    <span class="font-medium text-slate-700">Adjust Stock</span>
                    <span class="text-slate-400">→</span>
                </a>

                <a href="{{ route('admin.purchase-orders.index') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 hover:bg-slate-50 transition">
                    <span class="font-medium text-slate-700">Purchase Orders</span>
                    <span class="text-slate-400">→</span>
                </a>

                <a href="{{ route('admin.customers.index') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 hover:bg-slate-50 transition">
                    <span class="font-medium text-slate-700">Customers</span>
                    <span class="text-slate-400">→</span>
                </a>

                <a href="{{ route('admin.reports.profit-loss') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 hover:bg-slate-50 transition">
                    <span class="font-medium text-slate-700">Profit & Loss</span>
                    <span class="text-slate-400">→</span>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 hover:bg-slate-50 transition">
                    <span class="font-medium text-slate-700">Business Settings</span>
                    <span class="text-slate-400">→</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Lower Panels -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Recent Sales -->
        <div class="xl:col-span-2 rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Recent Sales</h2>
                    <p class="text-sm text-slate-500">Latest transaction activity across your store operations.</p>
                </div>
                <a href="{{ route('admin.transactions.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    View All
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">Reference</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">Store</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">Cashier</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">Amount</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $recentTransactions = \App\Models\RetailTransaction::query()
                                ->when(auth()->user()->role?->slug !== 'super-admin', fn ($q) => $q->where('tenant_id', auth()->user()->tenant_id))
                                ->with(['store', 'cashier'])
                                ->latest()
                                ->take(8)
                                ->get();
                        @endphp

                        @forelse($recentTransactions as $transaction)
                            <tr class="border-t border-slate-100">
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $transaction->transaction_ref }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $transaction->store->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $transaction->cashier->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-slate-800 font-semibold">{{ number_format($transaction->total_amount, 2) }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $transaction->transacted_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                                    No recent sales found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Alerts / Notifications -->
        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Alerts & Activity</h2>
                    <p class="text-sm text-slate-500">Recent notifications and stock attention points.</p>
                </div>
            </div>

            <div class="space-y-4">
                @php
                    $lowStockProducts = \App\Models\Product::query()
                        ->when(auth()->user()->role?->slug !== 'super-admin', fn ($q) => $q->where('tenant_id', auth()->user()->tenant_id))
                        ->where('stock_qty', '<=', 5)
                        ->orderBy('stock_qty')
                        ->take(5)
                        ->get();

                    $latestNotifications = auth()->user()
                        ? auth()->user()->notifications()->latest()->take(5)->get()
                        : collect();
                @endphp

                <div>
                    <h3 class="text-sm font-semibold text-slate-700 mb-3">Low Stock Alerts</h3>
                    <div class="space-y-2">
                        @forelse($lowStockProducts as $product)
                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
                                <p class="font-medium text-amber-900">{{ $product->name }}</p>
                                <p class="text-sm text-amber-700">Remaining stock: {{ $product->stock_qty }}</p>
                            </div>
                        @empty
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">
                                No low stock alerts right now.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="pt-2">
                    <h3 class="text-sm font-semibold text-slate-700 mb-3">Latest Notifications</h3>
                    <div class="space-y-2">
                        @forelse($latestNotifications as $notification)
                            <div class="rounded-xl border {{ $notification->read_at ? 'border-slate-200 bg-slate-50' : 'border-blue-200 bg-blue-50' }} px-4 py-3">
                                <p class="text-sm font-medium text-slate-800">
                                    {{ $notification->data['message'] ?? 'Notification' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $notification->created_at->format('Y-m-d H:i') }}
                                </p>
                            </div>
                        @empty
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">
                                No recent notifications.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Extra Analytics Panels -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Cash Flow Snapshot</h2>
                    <p class="text-sm text-slate-500">Placeholder card for revenue vs expenses chart.</p>
                </div>
            </div>

            <div class="h-64 rounded-2xl border border-dashed border-slate-300 bg-slate-50 flex items-center justify-center">
                <div class="text-center">
                    <p class="font-semibold text-slate-700">Cash Flow Chart</p>
                    <p class="text-sm text-slate-500 mt-2">Ready for Chart.js integration</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Top Selling Products</h2>
                    <p class="text-sm text-slate-500">Quick product performance overview.</p>
                </div>
            </div>

            @php
                $topProducts = \Illuminate\Support\Facades\DB::table('transaction_items')
                    ->join('retail_transactions', 'transaction_items.retail_transaction_id', '=', 'retail_transactions.id')
                    ->when(auth()->user()->role?->slug !== 'super-admin', fn ($q) => $q->where('retail_transactions.tenant_id', auth()->user()->tenant_id))
                    ->where('retail_transactions.transaction_type', 'sale')
                    ->select('transaction_items.product_name', \Illuminate\Support\Facades\DB::raw('SUM(transaction_items.qty) as total_qty'))
                    ->groupBy('transaction_items.product_name')
                    ->orderByDesc('total_qty')
                    ->limit(6)
                    ->get();
            @endphp

            <div class="space-y-3">
                @forelse($topProducts as $product)
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $product->product_name }}</p>
                        <span class="rounded-lg bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-700">
                            {{ $product->total_qty }} sold
                        </span>
                    </div>
                @empty
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">
                        No product sales data yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
