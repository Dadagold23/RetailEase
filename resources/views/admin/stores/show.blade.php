@extends('layouts.admin')

@section('title', 'Store Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-3">
    <p><strong>Tenant:</strong> {{ $store->tenant->name ?? 'N/A' }}</p>
    <p><strong>Name:</strong> {{ $store->name }}</p>
    <p><strong>Code:</strong> {{ $store->code }}</p>
    <p><strong>Type:</strong> {{ $store->type ?: 'N/A' }}</p>
    <p><strong>Address:</strong> {{ $store->address ?: 'N/A' }}</p>
    <p><strong>City:</strong> {{ $store->city ?: 'N/A' }}</p>
    <p><strong>State:</strong> {{ $store->state ?: 'N/A' }}</p>
    <p><strong>Country:</strong> {{ $store->country ?: 'N/A' }}</p>
    <p><strong>Timezone:</strong> {{ $store->timezone }}</p>
    <p><strong>Status:</strong> {{ ucfirst($store->status) }}</p>
</div>
@endsection
________________________________________
