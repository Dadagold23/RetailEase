@extends('layouts.admin')

@section('title', 'Role Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-3">
    <p><strong>Name:</strong> {{ $role->name }}</p>
    <p><strong>Slug:</strong> {{ $role->slug }}</p>
    <p><strong>Description:</strong> {{ $role->description ?: 'N/A' }}</p>
    <p><strong>Status:</strong> {{ ucfirst($role->status) }}</p>

    <div>
        <strong>Permissions:</strong>
        <ul class="list-disc pl-5 mt-2">
            @forelse($role->permissions as $permission)
                <li>{{ $permission->name }} ({{ $permission->module }})</li>
            @empty
                <li>No permissions assigned.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection