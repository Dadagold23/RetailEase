@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">Name</label>
        <input type="text" name="name" value="{{ old('name', $tenant->name ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Code</label>
        <input type="text" name="code" value="{{ old('code', $tenant->code ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email', $tenant->email ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $tenant->phone ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1 font-medium">Address</label>
        <textarea name="address" class="w-full border rounded px-3 py-2">{{ old('address', $tenant->address ?? '') }}</textarea>
    </div>

    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
            <option value="active" @selected(old('status', $tenant->status ?? '') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $tenant->status ?? '') === 'inactive')>Inactive</option>
            <option value="suspended" @selected(old('status', $tenant->status ?? '') === 'suspended')>Suspended</option>
        </select>
    </div>
</div>

<div class="mt-4">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
