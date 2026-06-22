@extends('layouts.admin')

@section('title', 'Tenants')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Tenants</h3>
    <a href="{{ route('admin.tenants.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Tenant</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Code</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Phone</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tenants as $tenant)
                <tr class="border-t">
                    <td class="p-3">{{ $tenant->name }}</td>
                    <td class="p-3">{{ $tenant->code }}</td>
                    <td class="p-3">{{ $tenant->email }}</td>
                    <td class="p-3">{{ $tenant->phone }}</td>
                    <td class="p-3">{{ ucfirst($tenant->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.tenants.show', $tenant) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.tenants.edit', $tenant) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.tenants.destroy', $tenant) }}" onsubmit="return confirm('Delete this tenant?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">No tenants found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $tenants->links() }}
</div>
@endsection
