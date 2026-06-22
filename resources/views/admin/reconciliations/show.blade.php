@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Reconciliation Details</h2>
        <p class="text-muted mb-0">View reconciliation record.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reconciliations.edit', $reconciliation) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('admin.reconciliations.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6"><strong>Business Date:</strong><br>{{ $reconciliation->business_date ?? '-' }}</div>
            <div class="col-md-6"><strong>Status:</strong><br>{{ ucfirst($reconciliation->status ?? 'pending') }}</div>
            <div class="col-md-6"><strong>Store:</strong><br>{{ $reconciliation->store->name ?? '-' }}</div>
            <div class="col-md-6"><strong>User:</strong><br>{{ $reconciliation->user->name ?? '-' }}</div>
            <div class="col-md-6"><strong>Cashier Shift:</strong><br>#{{ $reconciliation->cashierShift->id ?? '-' }}</div>
            <div class="col-md-6"><strong>Expected Cash:</strong><br>₦{{ number_format($reconciliation->expected_cash ?? 0, 2) }}</div>
            <div class="col-md-6"><strong>Actual Cash:</strong><br>₦{{ number_format($reconciliation->actual_cash ?? 0, 2) }}</div>
            <div class="col-md-6"><strong>Difference:</strong><br>₦{{ number_format($reconciliation->difference_amount ?? 0, 2) }}</div>
            <div class="col-12"><strong>Notes:</strong><br>{{ $reconciliation->notes ?? '-' }}</div>
        </div>
    </div>
</div>
@endsection
