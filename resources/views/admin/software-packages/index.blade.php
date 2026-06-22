@extends('layouts.admin')

@section('title', 'Software Packages')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">All Software Packages</h3>
    <a href="{{ route('admin.software-packages.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Package</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Platform</th>
                <th class="p-3 text-left">Version</th>
                <th class="p-3 text-left">Tenant</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Released At</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($softwarePackages as $softwarePackage)
                <tr class="border-t">
                    <td class="p-3">{{ $softwarePackage->name }}</td>
                    <td class="p-3">{{ $softwarePackage->platform }}</td>
                    <td class="p-3">{{ $softwarePackage->version }}</td>
                    <td class="p-3">{{ $softwarePackage->tenant->name ?? 'Global' }}</td>
                    <td class="p-3">{{ ucfirst($softwarePackage->status) }}</td>
                    <td class="p-3">{{ $softwarePackage->released_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.software-packages.show', $softwarePackage) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.software-packages.edit', $softwarePackage) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.software-packages.destroy', $softwarePackage) }}" onsubmit="return confirm('Delete this package?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">No software packages found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $softwarePackages->links() }}</div>
@endsection
