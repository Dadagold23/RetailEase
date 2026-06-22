<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RetailTransaction;
use App\Services\Dashboard\DashboardWidgetService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(DashboardWidgetService $dashboardWidgetService)
    {
        $user = auth()->user();
        $isSuperAdmin = $user->role?->slug === 'super-admin';

        $recentTransactions = RetailTransaction::query()
            ->when(!$isSuperAdmin, fn ($q) => $q->where('tenant_id', $user->tenant_id))
            ->with(['store', 'cashier'])
            ->latest()
            ->take(8)
            ->get();

        $lowStockProducts = Product::query()
            ->when(!$isSuperAdmin, fn ($q) => $q->where('tenant_id', $user->tenant_id))
            ->where('stock_qty', '<=', 5)
            ->orderBy('stock_qty')
            ->take(5)
            ->get();

        $topProducts = DB::table('transaction_items')
            ->join('retail_transactions', 'transaction_items.retail_transaction_id', '=', 'retail_transactions.id')
            ->when(!$isSuperAdmin, fn ($q) => $q->where('retail_transactions.tenant_id', $user->tenant_id))
            ->where('retail_transactions.transaction_type', 'sale')
            ->select('transaction_items.product_name', DB::raw('SUM(transaction_items.qty) as total_qty'))
            ->groupBy('transaction_items.product_name')
            ->orderByDesc('total_qty')
            ->limit(6)
            ->get();

        $latestNotifications = $user->notifications()->latest()->take(5)->get();

        $widgets = $dashboardWidgetService->getWidgetsForUser($user);

        return view('admin.dashboard', compact(
            'widgets',
            'recentTransactions',
            'lowStockProducts',
            'topProducts',
            'latestNotifications'
        ));
    }
}
