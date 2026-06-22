@extends('layouts.admin')

@section('title', 'Device Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-3">
    <p><strong>Tenant:</strong> {{ $device->tenant->name ?? 'N/A' }}</p>
    <p><strong>Store:</strong> {{ $device->store->name ?? 'N/A' }}</p>
    <p><strong>Device Name:</strong> {{ $device->device_name }}</p>
    <p><strong>Device Code:</strong> {{ $device->device_code }}</p>
    <p><strong>Device Type:</strong> {{ strtoupper($device->device_type) }}</p>
    <p><strong>Serial Number:</strong> {{ $device->serial_number }}</p>
    <p><strong>API Key:</strong> <span class="break-all">{{ $device->api_key }}</span></p>
    <p><strong>App Version:</strong> {{ $device->app_version ?: 'N/A' }}</p>
    <p><strong>IP Address:</strong> {{ $device->ip_address ?: 'N/A' }}</p>
    <p><strong>MAC Address:</strong> {{ $device->mac_address ?: 'N/A' }}</p>
    <p><strong>Last Seen:</strong> {{ $device->last_seen_at?->format('Y-m-d H:i:s') ?: 'Never' }}</p>
    <p><strong>Status:</strong> {{ ucfirst($device->status) }}</p>
</div>
@endsection
