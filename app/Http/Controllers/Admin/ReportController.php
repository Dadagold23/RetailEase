<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RetailTransaction;
use App\Models\Store;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dashboard(\Illuminate\Http\Request $request)
    {
        $query = RetailTransaction::query()->with(['store', 'device'])->where('transaction_type', 'sale');

        if (auth()->user()->role?->slug !== 'super-admin') {
            $query->where('tenant_id', auth()->user()->tenant_id);
        } elseif ($request->filled('tenant_id')) {
            $query->where('tenant_id', $request->integer('tenant_id'));
        }

        if ($request->filled('store_id')) {
            $query->where('store_id', $request->integer('store_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transacted_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transacted_at', '<=', $request->date('date_to'));
        }

        $totalSales = (clone $query)->sum('total_amount');
        $transactionCount = (clone $query)->count();
        $recentSales = (clone $query)->latest()->take(10)->get();

        $productCount = Product::forCurrentTenant()->count();
        $tenantCount = Tenant::count();
        $storeCount = Store::forCurrentTenant()->count();
        $stores = Store::forCurrentTenant()->orderBy('name')->get();
        $tenants = auth()->user()->role?->slug === 'super-admin' ? Tenant::orderBy('name')->get() : collect();

        $topProducts = DB::table('transaction_items')
            ->join('retail_transactions', 'transaction_items.retail_transaction_id', '=', 'retail_transactions.id')
            ->when(auth()->user()->role?->slug !== 'super-admin', function ($q) {
                $q->where('retail_transactions.tenant_id', auth()->user()->tenant_id);
            })
            ->when($request->filled('tenant_id'), fn ($q) => $q->where('retail_transactions.tenant_id', $request->integer('tenant_id')))
            ->when($request->filled('store_id'), fn ($q) => $q->where('retail_transactions.store_id', $request->integer('store_id')))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('retail_transactions.transacted_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('retail_transactions.transacted_at', '<=', $request->date('date_to')))
            ->select('transaction_items.product_name', DB::raw('SUM(transaction_items.qty) as total_qty'), DB::raw('SUM(transaction_items.total_price) as total_sales'))
            ->groupBy('transaction_items.product_name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        $lowStockProducts = Product::forCurrentTenant()
            ->where('stock_qty', '<=', 5)
            ->orderBy('stock_qty')
            ->take(10)
            ->get();

        return view('admin.reports.dashboard', compact(
            'totalSales',
            'transactionCount',
            'productCount',
            'tenantCount',
            'storeCount',
            'recentSales',
            'topProducts',
            'lowStockProducts',
            'stores',
            'tenants'
        ));
    }
    public function cashierSummary(\Illuminate\Http\Request $request)
    {
    $date = $request->input('date', now()->toDateString());

    $summary = \App\Models\RetailTransaction::query()
        ->selectRaw('cashier_id, store_id, COUNT(*) as total_transactions, SUM(total_amount) as total_sales')
        ->with(['cashier', 'store'])
        ->whereDate('transacted_at', $date)
        ->where('transaction_type', 'sale')
        ->when(auth()->user()->role?->slug !== 'super-admin', function ($q) {
            $q->where('tenant_id', auth()->user()->tenant_id);
        })
        ->groupBy('cashier_id', 'store_id')
        ->get();

        return view('admin.reports.cashier-summary', compact('summary', 'date'));
    }
    public function profitLoss(\Illuminate\Http\Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->endOfMonth()->toDateString());

        $salesQuery = \App\Models\RetailTransaction::query()
            ->where('transaction_type', 'sale')
            ->whereBetween('transacted_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        $expenseQuery = \App\Models\Expense::query()
            ->whereBetween('expense_date', [$dateFrom, $dateTo]);

        if (auth()->user()->role?->slug !== 'super-admin') {
            $salesQuery->where('tenant_id', auth()->user()->tenant_id);
            $expenseQuery->where('tenant_id', auth()->user()->tenant_id);
        }

        if ($request->filled('store_id')) {
            $salesQuery->where('store_id', $request->integer('store_id'));
            $expenseQuery->where('store_id', $request->integer('store_id'));
        }

        $totalRevenue = (clone $salesQuery)->sum('total_amount');
        $totalExpenses = (clone $expenseQuery)->sum('amount');

        $cogs = \App\Models\TransactionItem::query()
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('retail_transactions', 'transaction_items.retail_transaction_id', '=', 'retail_transactions.id')
            ->where('retail_transactions.transaction_type', 'sale')
            ->whereBetween('retail_transactions.transacted_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when(auth()->user()->role?->slug !== 'super-admin', function ($q) {
                $q->where('retail_transactions.tenant_id', auth()->user()->tenant_id);
            })
            ->when($request->filled('store_id'), function ($q) use ($request) {
                $q->where('retail_transactions.store_id', $request->integer('store_id'));
            })
            ->selectRaw('SUM(transaction_items.qty * products.cost_price) as total_cogs')
            ->value('total_cogs') ?? 0;

        $grossProfit = $totalRevenue - (float) $cogs;
        $netProfit = $grossProfit - (float) $totalExpenses;

        $stores = \App\Models\Store::forCurrentTenant()->orderBy('name')->get();

        return view('admin.reports.profit-loss', compact(
            'dateFrom',
            'dateTo',
            'totalRevenue',
            'totalExpenses',
            'cogs',
            'grossProfit',
            'netProfit',
            'stores'
        ));
    }

}






