@extends('layouts.admin')

@section('title', 'Tenant Details')

@section('content')
<div class="bg-white rounded shadow p-6 space-y-3">
    <p><strong>Name:</strong> {{ $tenant->name }}</p>
    <p><strong>Code:</strong> {{ $tenant->code }}</p>
    <p><strong>Email:</strong> {{ $tenant->email }}</p>
    <p><strong>Phone:</strong> {{ $tenant->phone }}</p>
    <p><strong>Address:</strong> {{ $tenant->address }}</p>
    <p><strong>Status:</strong> {{ ucfirst($tenant->status) }}</p>
</div>
@endsection
