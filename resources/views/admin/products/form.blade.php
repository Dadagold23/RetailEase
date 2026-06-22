@csrf

<x-admin.form-grid>
    <div>
        <label class="block mb-1 font-medium text-slate-700">Tenant</label>
        <select name="tenant_id" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="">Select Tenant</option>
            @foreach($tenants as $tenantOption)
                <option value="{{ $tenantOption->id }}" @selected(old('tenant_id', $product->tenant_id ?? '') == $tenantOption->id)>
                    {{ $tenantOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Category</label>
        <select name="category_id" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="">Select Category</option>
            @foreach($categories as $categoryOption)
                <option value="{{ $categoryOption->id }}" @selected(old('category_id', $product->category_id ?? '') == $categoryOption->id)>
                    {{ $categoryOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Product Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">SKU</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Barcode</label>
        <input type="text" name="barcode" value="{{ old('barcode', $product->barcode ?? '') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Product Image</label>
        <input type="file" name="image" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Cost Price</label>
        <input type="number" step="0.01" min="0" name="cost_price" value="{{ old('cost_price', $product->cost_price ?? 0) }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Selling Price</label>
        <input type="number" step="0.01" min="0" name="selling_price" value="{{ old('selling_price', $product->selling_price ?? 0) }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Tax Rate (%)</label>
        <input type="number" step="0.01" min="0" name="tax_rate" value="{{ old('tax_rate', $product->tax_rate ?? 0) }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Stock Quantity</label>
        <input type="number" min="0" name="stock_qty" value="{{ old('stock_qty', $product->stock_qty ?? 0) }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-slate-700">Status</label>
        <select name="status" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="active" @selected(old('status', $product->status ?? '') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $product->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1 font-medium text-slate-700">Description</label>
        <textarea name="description" rows="4" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</x-admin.form-grid>

<x-admin.form-actions>
    <button class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
        Save Product
    </button>
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
        Cancel
    </a>
</x-admin.form-actions>
