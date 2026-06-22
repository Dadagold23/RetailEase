@extends('layouts.admin')

@section('title', 'Integrations')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">Integration Endpoints</h3>
    <a href="{{ route('admin.integrations.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Integration</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Provider</th>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Endpoint URL</th>
                <th class="p-3 text-left">Auth Type</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($integrations as $integration)
                <tr class="border-t">
                    <td class="p-3">{{ $integration->provider }}</td>
                    <td class="p-3">{{ $integration->tenant->name ?? 'Global' }}</td>
                    <td class="p-3 break-all">{{ $integration->endpoint_url }}</td>
                    <td class="p-3">{{ $integration->auth_type ?? 'N/A' }}</td>
                    <td class="p-3">{{ ucfirst($integration->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.integrations.show', $integration) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.integrations.edit', $integration) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.integrations.destroy', $integration) }}" onsubmit="return confirm('Delete this integration?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">No integrations found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $integrations->links() }}</div>
@endsection
