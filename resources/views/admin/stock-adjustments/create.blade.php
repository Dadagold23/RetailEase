@extends('layouts.admin')

@section('title', 'New Stock Adjustment')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.stock-adjustments.store') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Store</label>
                <select name="store_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Store</option>
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Product</label>
                <select name="product_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->stock_qty }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Adjustment Type</label>
                <select name="adjustment_type" class="w-full border rounded px-3 py-2">
                    <option value="increase">Increase</option>
                    <option value="decrease">Decrease</option>
                    <option value="set">Set Exact Quantity</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Quantity</label>
                <input type="number" min="0" name="quantity" class="w-full border rounded px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-1 font-medium">Reason</label>
                <input type="text" name="reason" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
        </div>
    </form>
</div>
@endsection
