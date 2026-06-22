@extends('layouts.admin')

@section('title', 'Reports Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded shadow p-5">
        <p class="text-sm text-gray-500">Total Sales</p>
        <p class="text-2xl font-bold mt-2">{{ number_format($totalSales, 2) }}</p>
    </div>

    <div class="bg-white rounded shadow p-5">
        <p class="text-sm text-gray-500">Transactions</p>
        <p class="text-2xl font-bold mt-2">{{ $transactionCount }}</p>
    </div>

    <div class="bg-white rounded shadow p-5">
        <p class="text-sm text-gray-500">Products</p>
        <p class="text-2xl font-bold mt-2">{{ $productCount }}</p>
    </div>

    <div class="bg-white rounded shadow p-5">
        <p class="text-sm text-gray-500">Tenants</p>
        <p class="text-2xl font-bold mt-2">{{ $tenantCount }}</p>
    </div>

    <div class="bg-white rounded shadow p-5">
        <p class="text-sm text-gray-500">Stores</p>
        <p class="text-2xl font-bold mt-2">{{ $storeCount }}</p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="bg-white rounded shadow p-5">
        <h3 class="text-lg font-semibold mb-4">Recent Sales</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Reference</th>
                        <th class="p-3 text-left">Store</th>
                        <th class="p-3 text-left">Device</th>
                        <th class="p-3 text-left">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                        <tr class="border-t">
                            <td class="p-3">{{ $sale->transaction_ref }}</td>
                            <td class="p-3">{{ $sale->store->name ?? 'N/A' }}</td>
                            <td class="p-3">{{ $sale->device->device_name ?? 'N/A' }}</td>
                            <td class="p-3">{{ number_format($sale->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-3 text-center text-gray-500">No sales found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded shadow p-5">
        <h3 class="text-lg font-semibold mb-4">Top Products</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Product</th>
                        <th class="p-3 text-left">Qty Sold</th>
                        <th class="p-3 text-left">Sales Value</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProducts as $product)
                        <tr class="border-t">
                            <td class="p-3">{{ $product->product_name }}</td>
                            <td class="p-3">{{ $product->total_qty }}</td>
                            <td class="p-3">{{ number_format($product->total_sales, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-3 text-center text-gray-500">No product stats found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded shadow p-5 mt-6">
    <h3 class="text-lg font-semibold mb-4">Low Stock Alerts</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Product</th>
                    <th class="p-3 text-left">SKU</th>
                    <th class="p-3 text-left">Stock Qty</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStockProducts as $product)
                    <tr class="border-t">
                        <td class="p-3">{{ $product->name }}</td>
                        <td class="p-3">{{ $product->sku }}</td>
                        <td class="p-3">{{ $product->stock_qty }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-3 text-center text-gray-500">No low stock products.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded shadow p-5 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
        @if($tenants->count())
            <div>
                <label class="block mb-1 font-medium">Tenant</label>
                <select name="tenant_id" class="w-full border rounded px-3 py-2">
                    <option value="">All Tenants</option>
                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}" @selected(request('tenant_id') == $tenant->id)>{{ $tenant->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="block mb-1 font-medium">Store</label>
            <select name="store_id" class="w-full border rounded px-3 py-2">
                <option value="">All Stores</option>
                @foreach($stores as $store)
                    <option value="{{ $store->id }}" @selected(request('store_id') == $store->id)>{{ $store->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">From</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block mb-1 font-medium">To</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border rounded px-3 py-2">
        </div>

        <div class="flex items-end gap-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
            <a href="{{ route('admin.reports.dashboard') }}" class="bg-gray-200 px-4 py-2 rounded">Reset</a>
        </div>
    </form>
</div>
@endsection
