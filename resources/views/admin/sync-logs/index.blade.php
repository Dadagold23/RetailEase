@extends('layouts.admin')

@section('title', 'Sync Logs')

@section('content')
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Sync Type</th>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Store</th>
                <th class="p-3 text-left">Device</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Synced At</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($syncLogs as $syncLog)
                <tr class="border-t">
                    <td class="p-3">{{ $syncLog->sync_type }}</td>
                    <td class="p-3">{{ $syncLog->tenant->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $syncLog->store->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $syncLog->device->device_name ?? 'N/A' }}</td>
                    <td class="p-3">{{ ucfirst($syncLog->status) }}</td>
                    <td class="p-3">{{ $syncLog->synced_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.sync-logs.show', $syncLog) }}" class="text-blue-600">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">No sync logs found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $syncLogs->links() }}</div>
@endsection
