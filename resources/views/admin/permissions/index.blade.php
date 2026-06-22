@extends('layouts.admin')

@section('title', 'Permissions')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Permissions</h3>
    <a href="{{ route('admin.permissions.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Permission</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Slug</th>
                <th class="p-3 text-left">Module</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($permissions as $permission)
                <tr class="border-t">
                    <td class="p-3">{{ $permission->name }}</td>
                    <td class="p-3">{{ $permission->slug }}</td>
                    <td class="p-3">{{ $permission->module ?: 'N/A' }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.permissions.show', $permission) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.permissions.edit', $permission) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.permissions.destroy', $permission) }}" onsubmit="return confirm('Delete this permission?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-4 text-center text-gray-500">No permissions found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $permissions->links() }}</div>
@endsection
