@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">Tenant</label>
        <select name="tenant_id" class="w-full border rounded px-3 py-2">
            <option value="">Select Tenant</option>
            @foreach($tenants as $tenantOption)
                <option value="{{ $tenantOption->id }}" @selected(old('tenant_id', $configuration->tenant_id ?? '') == $tenantOption->id)>
                    {{ $tenantOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Store</label>
        <select name="store_id" class="w-full border rounded px-3 py-2">
            <option value="">Global</option>
            @foreach($stores as $storeOption)
                <option value="{{ $storeOption->id }}" @selected(old('store_id', $configuration->store_id ?? '') == $storeOption->id)>
                    {{ $storeOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Config Key</label>
        <input type="text" name="config_key" value="{{ old('config_key', $configuration->config_key ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Version</label>
        <input type="text" name="version" value="{{ old('version', $configuration->version ?? '1.0.0') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
            <option value="active" @selected(old('status', $configuration->status ?? '') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $configuration->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1 font-medium">Config Value</label>
        <textarea name="config_value" rows="8" class="w-full border rounded px-3 py-2">{{ old('config_value', $configuration->config_value ?? '') }}</textarea>
    </div>
</div>

<div class="mt-4">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
