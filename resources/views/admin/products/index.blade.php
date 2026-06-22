@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<x-admin.breadcrumbs :items="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Products']
]" />

<x-admin.page-header
    title="Products"
    subtitle="Manage your retail catalog, pricing, and stock records."
>
    <a href="{{ route('admin.products.create') }}">
        <x-admin.button-primary>
            Add Product
        </x-admin.button-primary>
    </a>
</x-admin.page-header>

<form method="GET" action="{{ route('admin.products.index') }}">
    <x-admin.filter-bar>
        <x-admin.search-input
            name="search"
            :value="request('search')"
            placeholder="Search by product name, SKU, or barcode"
        />

        <div>
            <label class="block mb-1 font-medium text-slate-700">Status</label>
            <select name="status" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="">All</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium text-slate-700">Stock Level</label>
            <select name="stock_filter" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="">All</option>
                <option value="low" @selected(request('stock_filter') === 'low')>Low Stock</option>
                <option value="in_stock" @selected(request('stock_filter') === 'in_stock')>In Stock</option>
            </select>
        </div>

        <div class="flex items-end gap-2">
            <x-admin.button-primary type="submit">
                Filter
            </x-admin.button-primary>

            <a href="{{ route('admin.products.index') }}">
                <x-admin.button-secondary type="button">
                    Reset
                </x-admin.button-secondary>
            </a>
        </div>
    </x-admin.filter-bar>
</form>

@if($products->count())
    <x-admin.table>
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Name</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">SKU</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Category</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Price</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Stock</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Status</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $product->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $product->sku }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $product->category->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-slate-800">{{ number_format($product->selling_price, 2) }}</td>
                    <td class="px-4 py-3">
                        @if($product->stock_qty <= 5)
                            <x-admin.badge color="amber">{{ $product->stock_qty }}</x-admin.badge>
                        @else
                            <x-admin.badge color="slate">{{ $product->stock_qty }}</x-admin.badge>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <x-admin.badge :color="$product->status === 'active' ? 'green' : 'slate'">
                            {{ ucfirst($product->status) }}
                        </x-admin.badge>
                    </td>
                    <td class="px-4 py-3">
                        <x-admin.action-group>
                            <a href="{{ route('admin.products.show', $product) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View
                            </a>

                            <a href="{{ route('admin.products.edit', $product) }}" class="text-amber-600 hover:text-amber-800 text-sm font-medium">
                                Edit
                            </a>

                            <x-admin.confirm-modal
                                title="Delete Product"
                                message="This will permanently remove the selected product record."
                                confirmText="Delete"
                            >
                                <x-slot:trigger>
                                    <button type="button" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Delete
                                    </button>
                                </x-slot:trigger>

                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-admin.button-danger type="submit">
                                        Delete
                                    </x-admin.button-danger>
                                </form>
                            </x-admin.confirm-modal>
                        </x-admin.action-group>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@else
    <x-admin.empty-state
        title="No products found"
        message="Try changing your filters or add your first product."
    >
        <a href="{{ route('admin.products.create') }}">
            <x-admin.button-primary>
                Add Product
            </x-admin.button-primary>
        </a>
    </x-admin.empty-state>
@endif
@endsection
