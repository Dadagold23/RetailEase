@extends('layouts.admin')

@section('title', 'Audit Log Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-4">
    <p><strong>User:</strong> {{ $auditLog->user->name ?? 'System' }}</p>
    <p><strong>Action:</strong> {{ ucfirst($auditLog->action) }}</p>
    <p><strong>Module:</strong> {{ $auditLog->module }}</p>
    <p><strong>Record ID:</strong> {{ $auditLog->record_id ?? 'N/A' }}</p>
    <p><strong>IP Address:</strong> {{ $auditLog->ip_address ?? 'N/A' }}</p>
    <p><strong>User Agent:</strong> {{ $auditLog->user_agent ?? 'N/A' }}</p>

    <div>
        <strong>Old Values</strong>
        <pre class="bg-gray-100 p-4 rounded overflow-auto text-sm">{{ $auditLog->old_values }}</pre>
    </div>

    <div>
        <strong>New Values</strong>
        <pre class="bg-gray-100 p-4 rounded overflow-auto text-sm">{{ $auditLog->new_values }}</pre>
    </div>
</div>
@endsection
