@extends('layouts.admin')

@section('title', 'Create Software Package')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1">Create Software Package</h2>
            <p class="text-muted mb-0">Add and manage deployable software packages for RetailEase.</p>
        </div>
        <a href="{{ route('admin.software-packages.index') }}" class="btn btn-outline-secondary mt-3 mt-md-0">
            Back to Packages
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-0">
            <div class="fw-semibold mb-2">Please fix the following:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-lg-5">
            <form method="POST" action="{{ route('admin.software-packages.store') }}">
                @csrf

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Package Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control form-control-lg @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="e.g. RetailEase POS Core"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="version" class="form-label fw-semibold">Version</label>
                        <input
                            type="text"
                            id="version"
                            name="version"
                            class="form-control form-control-lg @error('version') is-invalid @enderror"
                            value="{{ old('version') }}"
                            placeholder="e.g. 1.0.0"
                        >
                        @error('version')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Write a short description about this package..."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select
                            id="status"
                            name="status"
                            class="form-select form-select-lg @error('status') is-invalid @enderror"
                        >
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-3 mt-5">
                    <button type="submit" class="btn btn-primary px-4">
                        Save Package
                    </button>
                    <a href="{{ route('admin.software-packages.index') }}" class="btn btn-light border px-4">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
