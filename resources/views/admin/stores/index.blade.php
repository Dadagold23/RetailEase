@extends('layouts.admin')

@section('title', 'Stores')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Stores</h3>
    <a href="{{ route('admin.stores.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Store</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Store</th>
                <th class="p-3 text-left">Code</th>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Type</th>
                <th class="p-3 text-left">Location</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stores as $store)
                <tr class="border-t">
                    <td class="p-3">{{ $store->name }}</td>
                    <td class="p-3">{{ $store->code }}</td>
                    <td class="p-3">{{ $store->tenant->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $store->type ?: 'N/A' }}</td>
                    <td class="p-3">{{ trim(($store->city ?? '').', '.($store->state ?? ''), ', ') ?: 'N/A' }}</td>
                    <td class="p-3">{{ ucfirst($store->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.stores.show', $store) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.stores.edit', $store) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.stores.destroy', $store) }}" onsubmit="return confirm('Delete this store?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-4 text-center text-gray-500">No stores found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $stores->links() }}
</div>
@endsection
