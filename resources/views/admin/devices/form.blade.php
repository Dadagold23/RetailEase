@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">Tenant</label>
        <select name="tenant_id" class="w-full border rounded px-3 py-2">
            <option value="">Select Tenant</option>
            @foreach($tenants as $tenantOption)
                <option value="{{ $tenantOption->id }}" @selected(old('tenant_id', $device->tenant_id ?? '') == $tenantOption->id)>
                    {{ $tenantOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Store</label>
        <select name="store_id" class="w-full border rounded px-3 py-2">
            <option value="">Select Store</option>
            @foreach($stores as $storeOption)
                <option value="{{ $storeOption->id }}" @selected(old('store_id', $device->store_id ?? '') == $storeOption->id)>
                    {{ $storeOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Device Name</label>
        <input type="text" name="device_name" value="{{ old('device_name', $device->device_name ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Device Code</label>
        <input type="text" name="device_code" value="{{ old('device_code', $device->device_code ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Device Type</label>
        <select name="device_type" class="w-full border rounded px-3 py-2">
            <option value="pos" @selected(old('device_type', $device->device_type ?? '') === 'pos')>POS</option>
            <option value="kiosk" @selected(old('device_type', $device->device_type ?? '') === 'kiosk')>Kiosk</option>
            <option value="oms" @selected(old('device_type', $device->device_type ?? '') === 'oms')>OMS</option>
            <option value="dmd" @selected(old('device_type', $device->device_type ?? '') === 'dmd')>DMD</option>
            <option value="server" @selected(old('device_type', $device->device_type ?? '') === 'server')>Server</option>
            <option value="other" @selected(old('device_type', $device->device_type ?? '') === 'other')>Other</option>
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Serial Number</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $device->serial_number ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">App Version</label>
        <input type="text" name="app_version" value="{{ old('app_version', $device->app_version ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">IP Address</label>
        <input type="text" name="ip_address" value="{{ old('ip_address', $device->ip_address ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">MAC Address</label>
        <input type="text" name="mac_address" value="{{ old('mac_address', $device->mac_address ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
            <option value="active" @selected(old('status', $device->status ?? '') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $device->status ?? '') === 'inactive')>Inactive</option>
            <option value="blocked" @selected(old('status', $device->status ?? '') === 'blocked')>Blocked</option>
        </select>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
