<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RetailTransaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = RetailTransaction::with(['tenant', 'store', 'device', 'cashier'])
            ->latest()
            ->paginate(15);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function show(RetailTransaction $transaction)
    {
        $transaction->load(['tenant', 'store', 'device', 'cashier', 'items.product']);

        return view('admin.transactions.show', compact('transaction'));
    }
}
