<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::forCurrentTenant()
            ->with(['store', 'user'])
            ->latest('expense_date')
            ->paginate(15);

        return view('admin.expenses.index', compact('expenses'));
    }

    public function create()
    {
        $expense = new Expense();
        $stores = Store::forCurrentTenant()->orderBy('name')->get();
        $users = User::where('tenant_id', auth()->user()->tenant_id)->orderBy('name')->get();

        return view('admin.expenses.create', compact('expense', 'stores', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,approved,paid'],
            'store_id' => ['nullable', 'exists:stores,id'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        $validated['tenant_id'] = auth()->user()->tenant_id;

        Expense::create($validated);

        return redirect()->route('admin.expenses.index')->with('success', 'Expense created successfully.');
    }

    public function show(Expense $expense)
    {
        abort_unless($expense->tenant_id === auth()->user()->tenant_id, 403);

        $expense->load(['store', 'user']);

        return view('admin.expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        abort_unless($expense->tenant_id === auth()->user()->tenant_id, 403);

        $stores = Store::forCurrentTenant()->orderBy('name')->get();
        $users = User::where('tenant_id', auth()->user()->tenant_id)->orderBy('name')->get();

        return view('admin.expenses.edit', compact('expense', 'stores', 'users'));
    }

    public function update(Request $request, Expense $expense)
    {
        abort_unless($expense->tenant_id === auth()->user()->tenant_id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,approved,paid'],
            'store_id' => ['nullable', 'exists:stores,id'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        $expense->update($validated);

        return redirect()->route('admin.expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        abort_unless($expense->tenant_id === auth()->user()->tenant_id, 403);

        $expense->delete();

        return redirect()->route('admin.expenses.index')->with('success', 'Expense deleted successfully.');
    }
}
