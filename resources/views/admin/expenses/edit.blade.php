@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Edit Expense</h2>
        <p class="text-muted mb-0">Update expense details.</p>
    </div>
    <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.expenses.update', $expense) }}">
            @csrf
            @method('PUT')
            @include('admin.expenses.form')
        </form>
    </div>
</div>
@endsection
