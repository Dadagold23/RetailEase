@extends('layouts.admin')

@section('title', 'Configurations')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Configurations</h3>
    <a href="{{ route('admin.configurations.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Configuration</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Store</th>
                <th class="p-3 text-left">Key</th>
                <th class="p-3 text-left">Version</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($configurations as $configuration)
                <tr class="border-t">
                    <td class="p-3">{{ $configuration->tenant->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $configuration->store->name ?? 'Global' }}</td>
                    <td class="p-3">{{ $configuration->config_key }}</td>
                    <td class="p-3">{{ $configuration->version }}</td>
                    <td class="p-3">{{ ucfirst($configuration->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.configurations.show', $configuration) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.configurations.edit', $configuration) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.configurations.destroy', $configuration) }}" onsubmit="return confirm('Delete this configuration?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">No configurations found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $configurations->links() }}</div>
@endsection
