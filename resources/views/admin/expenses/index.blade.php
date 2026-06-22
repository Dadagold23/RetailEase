@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Expenses</h2>
        <p class="text-muted mb-0">Track business expenses by store and user.</p>
    </div>
    <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary rounded-3">
        <i class="bi bi-plus-circle me-1"></i> New Expense
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        @if($expenses->count())
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Store</th>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $expense)
                            <tr>
                                <td>{{ $expense->expense_date ?? '-' }}</td>
                                <td>{{ $expense->title ?? '-' }}</td>
                                <td>{{ $expense->store->name ?? '-' }}</td>
                                <td>{{ $expense->user->name ?? '-' }}</td>
                                <td>₦{{ number_format($expense->amount ?? 0, 2) }}</td>
                                <td>{{ ucfirst($expense->status ?? 'pending') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.expenses.show', $expense) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $expenses->links() }}
        @else
            <div class="text-center py-5 text-muted">
                No expenses found.
            </div>
        @endif
    </div>
</div>
@endsection
