<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label">Business Date</label>
        <input type="date" name="business_date" class="form-control @error('business_date') is-invalid @enderror"
               value="{{ old('business_date', isset($reconciliation->business_date) ? \Illuminate\Support\Carbon::parse($reconciliation->business_date)->format('Y-m-d') : '') }}">
        @error('business_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>
        @php $status = old('status', $reconciliation->status ?? 'pending'); @endphp
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="flagged" {{ $status === 'flagged' ? 'selected' : '' }}>Flagged</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Store</label>
        <select name="store_id" class="form-select @error('store_id') is-invalid @enderror">
            <option value="">Select Store</option>
            @foreach(($stores ?? collect()) as $store)
                <option value="{{ $store->id }}" {{ (string) old('store_id', $reconciliation->store_id ?? '') === (string) $store->id ? 'selected' : '' }}>
                    {{ $store->name }}
                </option>
            @endforeach
        </select>
        @error('store_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Cashier Shift</label>
        <select name="cashier_shift_id" class="form-select @error('cashier_shift_id') is-invalid @enderror">
            <option value="">Select Shift</option>
            @foreach(($cashierShifts ?? collect()) as $shift)
                <option value="{{ $shift->id }}" {{ (string) old('cashier_shift_id', $reconciliation->cashier_shift_id ?? '') === (string) $shift->id ? 'selected' : '' }}>
                    Shift #{{ $shift->id }}
                </option>
            @endforeach
        </select>
        @error('cashier_shift_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Expected Cash</label>
        <input type="number" step="0.01" name="expected_cash" class="form-control @error('expected_cash') is-invalid @enderror"
               value="{{ old('expected_cash', $reconciliation->expected_cash ?? '') }}">
        @error('expected_cash') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Actual Cash</label>
        <input type="number" step="0.01" name="actual_cash" class="form-control @error('actual_cash') is-invalid @enderror"
               value="{{ old('actual_cash', $reconciliation->actual_cash ?? '') }}">
        @error('actual_cash') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Difference</label>
        <input type="number" step="0.01" name="difference_amount" class="form-control @error('difference_amount') is-invalid @enderror"
               value="{{ old('difference_amount', $reconciliation->difference_amount ?? '') }}">
        @error('difference_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="4" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $reconciliation->notes ?? '') }}</textarea>
        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Save Reconciliation</button>
    <a href="{{ route('admin.reconciliations.index') }}" class="btn btn-light border">Cancel</a>
</div>
