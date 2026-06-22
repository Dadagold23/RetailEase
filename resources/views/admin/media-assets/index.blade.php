@extends('layouts.admin')

@section('title', 'Media Assets')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Media Assets</h3>
    <a href="{{ route('admin.media-assets.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Media Asset</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Type</th>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Version</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mediaAssets as $mediaAsset)
                <tr class="border-t">
                    <td class="p-3">{{ $mediaAsset->title }}</td>
                    <td class="p-3">{{ $mediaAsset->type ?? 'N/A' }}</td>
                    <td class="p-3">{{ $mediaAsset->tenant->name ?? 'Global' }}</td>
                    <td class="p-3">{{ $mediaAsset->version }}</td>
                    <td class="p-3">{{ ucfirst($mediaAsset->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.media-assets.show', $mediaAsset) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.media-assets.edit', $mediaAsset) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.media-assets.destroy', $mediaAsset) }}" onsubmit="return confirm('Delete this media asset?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">No media assets found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $mediaAssets->links() }}</div>
@endsection
