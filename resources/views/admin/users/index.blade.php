@extends('layouts.admin')

@section('title', 'Staff Users')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Staff Users</h3>
    <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add User</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Store</th>
                <th class="p-3 text-left">Role</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr class="border-t">
                    <td class="p-3">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3">{{ $user->tenant->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $user->store->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $user->role->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ ucfirst($user->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection
