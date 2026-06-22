@extends('layouts.admin')

@section('title', 'Devices')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Devices</h3>
    <a href="{{ route('admin.devices.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Device</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Device Name</th>
                <th class="p-3 text-left">Code</th>
                <th class="p-3 text-left">Type</th>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Store</th>
                <th class="p-3 text-left">Version</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($devices as $device)
                <tr class="border-t">
                    <td class="p-3">{{ $device->device_name }}</td>
                    <td class="p-3">{{ $device->device_code }}</td>
                    <td class="p-3">{{ strtoupper($device->device_type) }}</td>
                    <td class="p-3">{{ $device->tenant->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $device->store->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $device->app_version ?: 'N/A' }}</td>
                    <td class="p-3">{{ ucfirst($device->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.devices.show', $device) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.devices.edit', $device) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.devices.destroy', $device) }}" onsubmit="return confirm('Delete this device?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-4 text-center text-gray-500">No devices found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $devices->links() }}
</div>
@endsection
