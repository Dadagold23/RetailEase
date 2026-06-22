@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-1 font-medium">Permission Name</label>
        <input type="text" name="name" value="{{ old('name', $permission->name ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $permission->slug ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block mb-1 font-medium">Module</label>
        <input type="text" name="module" value="{{ old('module', $permission->module ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1 font-medium">Description</label>
        <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description', $permission->description ?? '') }}</textarea>
    </div>
</div>

<div class="mt-4">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
