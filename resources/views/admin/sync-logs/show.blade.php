@extends('layouts.admin')

@section('title', 'Sync Log Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-4">
    <p><strong>Sync Type:</strong> {{ $syncLog->sync_type }}</p>
    <p><strong>Tenant:</strong> {{ $syncLog->tenant->name ?? 'N/A' }}</p>
    <p><strong>Store:</strong> {{ $syncLog->store->name ?? 'N/A' }}</p>
    <p><strong>Device:</strong> {{ $syncLog->device->device_name ?? 'N/A' }}</p>
    <p><strong>Status:</strong> {{ ucfirst($syncLog->status) }}</p>
    <p><strong>Synced At:</strong> {{ $syncLog->synced_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</p>

    <div>
        <strong>Request Payload</strong>
        <pre class="bg-gray-100 p-4 rounded overflow-auto text-sm">{{ $syncLog->request_payload }}</pre>
    </div>

    <div>
        <strong>Response Payload</strong>
        <pre class="bg-gray-100 p-4 rounded overflow-auto text-sm">{{ $syncLog->response_payload }}</pre>
    </div>
</div>
@endsection
