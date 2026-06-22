@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">Name</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Role</label>
        <select name="role_id" class="w-full border rounded px-3 py-2">
            <option value="">Select Role</option>
            @foreach($roles as $roleOption)
                <option value="{{ $roleOption->id }}" @selected(old('role_id', $user->role_id ?? '') == $roleOption->id)>
                    {{ $roleOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Tenant</label>
        <select name="tenant_id" class="w-full border rounded px-3 py-2">
            <option value="">Select Tenant</option>
            @foreach($tenants as $tenantOption)
                <option value="{{ $tenantOption->id }}" @selected(old('tenant_id', $user->tenant_id ?? '') == $tenantOption->id)>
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
                <option value="{{ $storeOption->id }}" @selected(old('store_id', $user->store_id ?? '') == $storeOption->id)>
                    {{ $storeOption->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
            <option value="active" @selected(old('status', $user->status ?? '') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $user->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Password</label>
        <input type="password" name="password" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Confirm Password</label>
        <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
    </div>
</div>

<div class="mt-4">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
