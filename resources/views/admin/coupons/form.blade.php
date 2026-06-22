<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label">Code</label>
        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $coupon->code ?? '') }}">
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>
        @php $status = old('status', $coupon->status ?? 'active'); @endphp
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Discount Type</label>
        @php $type = old('discount_type', $coupon->discount_type ?? 'fixed'); @endphp
        <select name="discount_type" class="form-select @error('discount_type') is-invalid @enderror">
            <option value="fixed" {{ $type === 'fixed' ? 'selected' : '' }}>Fixed</option>
            <option value="percent" {{ $type === 'percent' ? 'selected' : '' }}>Percent</option>
        </select>
        @error('discount_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Discount Value</label>
        <input type="number" step="0.01" name="discount_value" class="form-control @error('discount_value') is-invalid @enderror"
               value="{{ old('discount_value', $coupon->discount_value ?? '') }}">
        @error('discount_value') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Starts At</label>
        <input type="datetime-local" name="starts_at" class="form-control @error('starts_at') is-invalid @enderror"
               value="{{ old('starts_at', isset($coupon->starts_at) ? \Illuminate\Support\Carbon::parse($coupon->starts_at)->format('Y-m-d\TH:i') : '') }}">
        @error('starts_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Expires At</label>
        <input type="datetime-local" name="expires_at" class="form-control @error('expires_at') is-invalid @enderror"
               value="{{ old('expires_at', isset($coupon->expires_at) ? \Illuminate\Support\Carbon::parse($coupon->expires_at)->format('Y-m-d\TH:i') : '') }}">
        @error('expires_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Usage Limit</label>
        <input type="number" name="usage_limit" class="form-control @error('usage_limit') is-invalid @enderror"
               value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}">
        @error('usage_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $coupon->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Save Coupon</button>
    <a href="{{ route('admin.coupons.index') }}" class="btn btn-light border">Cancel</a>
</div>
