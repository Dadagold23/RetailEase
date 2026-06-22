@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Create Reconciliation</h2>
        <p class="text-muted mb-0">Add a new reconciliation record.</p>
    </div>
    <a href="{{ route('admin.reconciliations.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.reconciliations.store') }}">
            @csrf
            @include('admin.reconciliations.form')
        </form>
    </div>
</div>
@endsection
