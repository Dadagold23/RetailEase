@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">Tenant</label>
        <select name="tenant_id" class="w-full border rounded px-3 py-2">
            <option value="">Select Tenant</option>
            @foreach($tenants as $tenantOption)
                <option value="{{ $tenantOption->id }}" @selected(old('tenant_id', $license->tenant_id ?? '') == $tenantOption->id)>
                    {{ $tenantOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Plan Name</label>
        <input type="text" name="plan_name" value="{{ old('plan_name', $license->plan_name ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Max Stores</label>
        <input type="number" min="1" name="max_stores" value="{{ old('max_stores', $license->max_stores ?? 1) }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Max Devices</label>
        <input type="number" min="1" name="max_devices" value="{{ old('max_devices', $license->max_devices ?? 1) }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Start Date</label>
        <input type="date" name="starts_at" value="{{ old('starts_at', isset($license) && $license->starts_at ? $license->starts_at->format('Y-m-d') : '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Expiry Date</label>
        <input type="date" name="expires_at" value="{{ old('expires_at', isset($license) && $license->expires_at ? $license->expires_at->format('Y-m-d') : '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
            <option value="active" @selected(old('status', $license->status ?? '') === 'active')>Active</option>
            <option value="expired" @selected(old('status', $license->status ?? '') === 'expired')>Expired</option>
            <option value="suspended" @selected(old('status', $license->status ?? '') === 'suspended')>Suspended</option>
        </select>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
