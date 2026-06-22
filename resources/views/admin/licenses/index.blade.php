@extends('layouts.admin')

@section('title', 'Licenses')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Licenses</h3>
    <a href="{{ route('admin.licenses.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add License</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Plan</th>
                <th class="p-3 text-left">Max Stores</th>
                <th class="p-3 text-left">Max Devices</th>
                <th class="p-3 text-left">Start Date</th>
                <th class="p-3 text-left">Expiry Date</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($licenses as $license)
                <tr class="border-t">
                    <td class="p-3">{{ $license->tenant->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $license->plan_name }}</td>
                    <td class="p-3">{{ $license->max_stores }}</td>
                    <td class="p-3">{{ $license->max_devices }}</td>
                    <td class="p-3">{{ $license->starts_at?->format('Y-m-d') ?: 'N/A' }}</td>
                    <td class="p-3">{{ $license->expires_at?->format('Y-m-d') ?: 'N/A' }}</td>
                    <td class="p-3">{{ ucfirst($license->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.licenses.show', $license) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.licenses.edit', $license) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.licenses.destroy', $license) }}" onsubmit="return confirm('Delete this license?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-4 text-center text-gray-500">No licenses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $licenses->links() }}
</div>
@endsection
