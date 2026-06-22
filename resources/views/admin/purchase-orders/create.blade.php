@extends('layouts.admin')

@section('title', 'New Purchase Order')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.purchase-orders.store') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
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
                <label class="block mb-1 font-medium">Supplier Name</label>
                <input type="text" name="supplier_name" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Order Date</label>
                <input type="date" name="order_date" class="w-full border rounded px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-1 font-medium">Notes</label>
                <textarea name="notes" class="w-full border rounded px-3 py-2"></textarea>
            </div>
        </div>

        <h4 class="font-semibold mb-3">Items</h4>

        <div class="space-y-4">
            @for($i = 0; $i < 3; $i++)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border rounded p-4">
                    <div>
                        <label class="block mb-1 font-medium">Product</label>
                        <select name="items[{{ $i }}][product_id]" class="w-full border rounded px-3 py-2">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Qty</label>
                        <input type="number" min="1" name="items[{{ $i }}][qty]" class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Unit Cost</label>
                        <input type="number" step="0.01" min="0" name="items[{{ $i }}][unit_cost]" class="w-full border rounded px-3 py-2">
                    </div>
                </div>
            @endfor
        </div>

        <div class="mt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
        </div>
    </form>
</div>
@endsection
