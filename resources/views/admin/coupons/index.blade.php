@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Coupons</h2>
        <p class="text-muted mb-0">Manage promotional coupons.</p>
    </div>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> New Coupon
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        @if($coupons->count())
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Status</th>
                            <th>Expires</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $coupon)
                            <tr>
                                <td>{{ $coupon->code ?? '-' }}</td>
                                <td>{{ ucfirst($coupon->discount_type ?? 'fixed') }}</td>
                                <td>{{ $coupon->discount_value ?? 0 }}</td>
                                <td>{{ ucfirst($coupon->status ?? 'inactive') }}</td>
                                <td>{{ $coupon->expires_at ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.coupons.show', $coupon) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $coupons->links() }}
        @else
            <div class="text-center py-5 text-muted">No coupons found.</div>
        @endif
    </div>
</div>
@endsection
