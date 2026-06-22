@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Reconciliations</h2>
        <p class="text-muted mb-0">Review cashier and end-of-day reconciliations.</p>
    </div>
    <a href="{{ route('admin.reconciliations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> New Reconciliation
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        @if($reconciliations->count())
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Business Date</th>
                            <th>Store</th>
                            <th>Cashier</th>
                            <th>Shift</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reconciliations as $reconciliation)
                            <tr>
                                <td>{{ $reconciliation->business_date ?? '-' }}</td>
                                <td>{{ $reconciliation->store->name ?? '-' }}</td>
                                <td>{{ $reconciliation->user->name ?? '-' }}</td>
                                <td>#{{ $reconciliation->cashierShift->id ?? '-' }}</td>
                                <td>{{ ucfirst($reconciliation->status ?? 'pending') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.reconciliations.show', $reconciliation) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="{{ route('admin.reconciliations.edit', $reconciliation) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $reconciliations->links() }}
        @else
            <div class="text-center py-5 text-muted">No reconciliations found.</div>
        @endif
    </div>
</div>
@endsection
