@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">Role Name</label>
        <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $role->slug ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1 font-medium">Description</label>
        <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description', $role->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
            <option value="active" @selected(old('status', $role->status ?? '') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $role->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="block mb-2 font-medium">Permissions</label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border rounded p-3 max-h-80 overflow-y-auto">
            @php
                $selectedPermissions = old('permissions', isset($role) ? $role->permissions->pluck('id')->toArray() : []);
            @endphp

            @foreach($permissions as $permission)
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                        @checked(in_array($permission->id, $selectedPermissions))>
                    <span>{{ $permission->name }} <small class="text-gray-500">({{ $permission->module }})</small></span>
                </label>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-4">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
