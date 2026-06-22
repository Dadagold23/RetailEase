<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Reconciliation;
use App\Models\Store;
use Illuminate\Http\Request;

class ReconciliationController extends Controller
{
    public function index()
    {
        $reconciliations = Reconciliation::forCurrentTenant()
            ->with(['store', 'cashierShift', 'user'])
            ->latest('business_date')
            ->paginate(15);

        return view('admin.reconciliations.index', compact('reconciliations'));
    }

    public function create()
    {
        $reconciliation = new Reconciliation();
        $stores = Store::forCurrentTenant()->orderBy('name')->get();
        $cashierShifts = CashierShift::forCurrentTenant()->latest()->get();

        return view('admin.reconciliations.create', compact('reconciliation', 'stores', 'cashierShifts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,completed,flagged'],
            'store_id' => ['nullable', 'exists:stores,id'],
            'cashier_shift_id' => ['nullable', 'exists:cashier_shifts,id'],
            'expected_cash' => ['nullable', 'numeric'],
            'actual_cash' => ['nullable', 'numeric'],
            'difference_amount' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['tenant_id'] = auth()->user()->tenant_id;
        $validated['user_id'] = auth()->id();

        Reconciliation::create($validated);

        return redirect()->route('admin.reconciliations.index')->with('success', 'Reconciliation created successfully.');
    }

    public function show(Reconciliation $reconciliation)
    {
        abort_unless($reconciliation->tenant_id === auth()->user()->tenant_id, 403);

        $reconciliation->load(['store', 'cashierShift', 'user']);

        return view('admin.reconciliations.show', compact('reconciliation'));
    }

    public function edit(Reconciliation $reconciliation)
    {
        abort_unless($reconciliation->tenant_id === auth()->user()->tenant_id, 403);

        $stores = Store::forCurrentTenant()->orderBy('name')->get();
        $cashierShifts = CashierShift::forCurrentTenant()->latest()->get();

        return view('admin.reconciliations.edit', compact('reconciliation', 'stores', 'cashierShifts'));
    }

    public function update(Request $request, Reconciliation $reconciliation)
    {
        abort_unless($reconciliation->tenant_id === auth()->user()->tenant_id, 403);

        $validated = $request->validate([
            'business_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,completed,flagged'],
            'store_id' => ['nullable', 'exists:stores,id'],
            'cashier_shift_id' => ['nullable', 'exists:cashier_shifts,id'],
            'expected_cash' => ['nullable', 'numeric'],
            'actual_cash' => ['nullable', 'numeric'],
            'difference_amount' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $reconciliation->update($validated);

        return redirect()->route('admin.reconciliations.index')->with('success', 'Reconciliation updated successfully.');
    }

    public function destroy(Reconciliation $reconciliation)
    {
        abort_unless($reconciliation->tenant_id === auth()->user()->tenant_id, 403);

        $reconciliation->delete();

        return redirect()->route('admin.reconciliations.index')->with('success', 'Reconciliation deleted successfully.');
    }
}
