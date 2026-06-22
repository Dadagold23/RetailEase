@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Expense Details</h2>
        <p class="text-muted mb-0">View complete expense information.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6"><strong>Title:</strong><br>{{ $expense->title ?? '-' }}</div>
            <div class="col-md-6"><strong>Amount:</strong><br>₦{{ number_format($expense->amount ?? 0, 2) }}</div>
            <div class="col-md-6"><strong>Date:</strong><br>{{ $expense->expense_date ?? '-' }}</div>
            <div class="col-md-6"><strong>Status:</strong><br>{{ ucfirst($expense->status ?? 'pending') }}</div>
            <div class="col-md-6"><strong>Store:</strong><br>{{ $expense->store->name ?? '-' }}</div>
            <div class="col-md-6"><strong>User:</strong><br>{{ $expense->user->name ?? '-' }}</div>
            <div class="col-12"><strong>Description:</strong><br>{{ $expense->description ?? '-' }}</div>
        </div>
    </div>
</div>
@endsection
