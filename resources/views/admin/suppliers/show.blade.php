@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Supplier Details</h2>
        <p class="text-muted mb-0">View supplier information.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6"><strong>Name:</strong><br>{{ $supplier->name ?? '-' }}</div>
            <div class="col-md-6"><strong>Status:</strong><br>{{ ucfirst($supplier->status ?? 'inactive') }}</div>
            <div class="col-md-6"><strong>Email:</strong><br>{{ $supplier->email ?? '-' }}</div>
            <div class="col-md-6"><strong>Phone:</strong><br>{{ $supplier->phone ?? '-' }}</div>
            <div class="col-md-6"><strong>Contact Person:</strong><br>{{ $supplier->contact_person ?? '-' }}</div>
            <div class="col-md-6"><strong>Address:</strong><br>{{ $supplier->address ?? '-' }}</div>
            <div class="col-12"><strong>Notes:</strong><br>{{ $supplier->notes ?? '-' }}</div>
        </div>
    </div>
</div>
@endsection
