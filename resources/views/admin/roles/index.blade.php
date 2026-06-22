@extends('layouts.admin')

@section('title', 'Roles')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Roles</h3>
    <a href="{{ route('admin.roles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Role</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Slug</th>
                <th class="p-3 text-left">Permissions</th>
                <th class="p-3 text-left">Users</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($roles as $role)
                <tr class="border-t">
                    <td class="p-3">{{ $role->name }}</td>
                    <td class="p-3">{{ $role->slug }}</td>
                    <td class="p-3">{{ $role->permissions_count }}</td>
                    <td class="p-3">{{ $role->users_count }}</td>
                    <td class="p-3">{{ ucfirst($role->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.roles.show', $role) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.roles.edit', $role) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">No roles found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $roles->links() }}</div>
@endsection
