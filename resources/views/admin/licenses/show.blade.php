@extends('layouts.admin')

@section('title', 'License Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-3">
    <p><strong>Tenant:</strong> {{ $license->tenant->name ?? 'N/A' }}</p>
    <p><strong>Plan Name:</strong> {{ $license->plan_name }}</p>
    <p><strong>Max Stores:</strong> {{ $license->max_stores }}</p>
    <p><strong>Max Devices:</strong> {{ $license->max_devices }}</p>
    <p><strong>Start Date:</strong> {{ $license->starts_at?->format('Y-m-d') ?: 'N/A' }}</p>
    <p><strong>Expiry Date:</strong> {{ $license->expires_at?->format('Y-m-d') ?: 'N/A' }}</p>
    <p><strong>Status:</strong> {{ ucfirst($license->status) }}</p>
</div>
@endsection
