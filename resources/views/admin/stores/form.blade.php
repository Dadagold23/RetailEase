@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">Tenant</label>
        <select name="tenant_id" class="w-full border rounded px-3 py-2">
            <option value="">Select Tenant</option>
            @foreach($tenants as $tenantOption)
                <option value="{{ $tenantOption->id }}" @selected(old('tenant_id', $store->tenant_id ?? '') == $tenantOption->id)>
                    {{ $tenantOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Store Name</label>
        <input type="text" name="name" value="{{ old('name', $store->name ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Store Code</label>
        <input type="text" name="code" value="{{ old('code', $store->code ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Type</label>
        <input type="text" name="type" value="{{ old('type', $store->type ?? '') }}" placeholder="Supermarket, Pharmacy, Restaurant..." class="w-full border rounded px-3 py-2">
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1 font-medium">Address</label>
        <textarea name="address" class="w-full border rounded px-3 py-2">{{ old('address', $store->address ?? '') }}</textarea>
    </div>

    <div>
        <label class="block mb-1 font-medium">City</label>
        <input type="text" name="city" value="{{ old('city', $store->city ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">State</label>
        <input type="text" name="state" value="{{ old('state', $store->state ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Country</label>
        <input type="text" name="country" value="{{ old('country', $store->country ?? 'Nigeria') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Timezone</label>
        <input type="text" name="timezone" value="{{ old('timezone', $store->timezone ?? 'Africa/Lagos') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
            <option value="active" @selected(old('status', $store->status ?? '') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $store->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
