<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $expense->title ?? '') }}">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Amount</label>
        <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror"
               value="{{ old('amount', $expense->amount ?? '') }}">
        @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Expense Date</label>
        <input type="date" name="expense_date" class="form-control @error('expense_date') is-invalid @enderror"
               value="{{ old('expense_date', isset($expense->expense_date) ? \Illuminate\Support\Carbon::parse($expense->expense_date)->format('Y-m-d') : '') }}">
        @error('expense_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @php $status = old('status', $expense->status ?? 'pending'); @endphp
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Store</label>
        <select name="store_id" class="form-select @error('store_id') is-invalid @enderror">
            <option value="">Select Store</option>
            @foreach(($stores ?? collect()) as $store)
                <option value="{{ $store->id }}" {{ (string) old('store_id', $expense->store_id ?? '') === (string) $store->id ? 'selected' : '' }}>
                    {{ $store->name }}
                </option>
            @endforeach
        </select>
        @error('store_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">User</label>
        <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">Select User</option>
            @foreach(($users ?? collect()) as $user)
                <option value="{{ $user->id }}" {{ (string) old('user_id', $expense->user_id ?? '') === (string) $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $expense->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Save Expense</button>
    <a href="{{ route('admin.expenses.index') }}" class="btn btn-light border">Cancel</a>
</div>
