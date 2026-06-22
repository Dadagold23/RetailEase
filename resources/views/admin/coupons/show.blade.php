@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Coupon Details</h2>
        <p class="text-muted mb-0">View coupon information.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6"><strong>Code:</strong><br>{{ $coupon->code ?? '-' }}</div>
            <div class="col-md-6"><strong>Status:</strong><br>{{ ucfirst($coupon->status ?? 'inactive') }}</div>
            <div class="col-md-6"><strong>Type:</strong><br>{{ ucfirst($coupon->discount_type ?? 'fixed') }}</div>
            <div class="col-md-6"><strong>Value:</strong><br>{{ $coupon->discount_value ?? 0 }}</div>
            <div class="col-md-6"><strong>Starts At:</strong><br>{{ $coupon->starts_at ?? '-' }}</div>
            <div class="col-md-6"><strong>Expires At:</strong><br>{{ $coupon->expires_at ?? '-' }}</div>
            <div class="col-md-6"><strong>Usage Limit:</strong><br>{{ $coupon->usage_limit ?? '-' }}</div>
            <div class="col-md-6"><strong>Used Count:</strong><br>{{ $coupon->used_count ?? 0 }}</div>
            <div class="col-12"><strong>Description:</strong><br>{{ $coupon->description ?? '-' }}</div>
        </div>
    </div>
</div>
@endsection
