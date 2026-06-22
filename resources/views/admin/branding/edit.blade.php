@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Branding Settings</h2>
        <p class="text-muted mb-0">Manage tenant logo, favicon, colors, and meta image.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.branding.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Brand Name</label>
                        <input type="text" name="brand_name" class="form-control"
                               value="{{ old('brand_name', $tenant->brand_name) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control"
                               value="{{ old('meta_title', $tenant->meta_title) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $tenant->meta_description) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Primary Color</label>
                        <input type="color" name="primary_color" class="form-control form-control-color"
                               value="{{ old('primary_color', $tenant->primary_color ?? '#2563eb') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Secondary Color</label>
                        <input type="color" name="secondary_color" class="form-control form-control-color"
                               value="{{ old('secondary_color', $tenant->secondary_color ?? '#0f172a') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" class="form-control">
                        @if($tenant->logo)
                            <img src="{{ $tenant->logo_url }}" class="img-fluid mt-2 rounded" style="max-height: 90px;">
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Favicon</label>
                        <input type="file" name="favicon" class="form-control">
                        @if($tenant->favicon)
                            <img src="{{ $tenant->favicon_url }}" class="img-fluid mt-2 rounded" style="max-height: 60px;">
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Meta Image</label>
                        <input type="file" name="meta_image" class="form-control">
                        @if($tenant->meta_image)
                            <img src="{{ $tenant->meta_image_url }}" class="img-fluid mt-2 rounded" style="max-height: 90px;">
                        @endif
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Save Branding</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
