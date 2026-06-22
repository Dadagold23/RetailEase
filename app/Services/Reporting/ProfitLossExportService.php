<?php

namespace App\Services\Reporting;

use App\Models\Expense;
use App\Models\RetailTransaction;
use App\Models\TransactionItem;

class ProfitLossExportService
{
    public function build(string $dateFrom, string $dateTo, ?int $tenantId = null, ?int $storeId = null): array
    {
        $salesQuery = RetailTransaction::query()
            ->where('transaction_type', 'sale')
            ->whereBetween('transacted_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        $expenseQuery = Expense::query()
            ->whereBetween('expense_date', [$dateFrom, $dateTo]);

        if ($tenantId) {
            $salesQuery->where('tenant_id', $tenantId);
            $expenseQuery->where('tenant_id', $tenantId);
        }

        if ($storeId) {
            $salesQuery->where('store_id', $storeId);
            $expenseQuery->where('store_id', $storeId);
        }

        $revenue = (float) $salesQuery->sum('total_amount');
        $expenses = (float) $expenseQuery->sum('amount');

        $cogs = TransactionItem::query()
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('retail_transactions', 'transaction_items.retail_transaction_id', '=', 'retail_transactions.id')
            ->where('retail_transactions.transaction_type', 'sale')
            ->whereBetween('retail_transactions.transacted_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($tenantId, fn ($q) => $q->where('retail_transactions.tenant_id', $tenantId))
            ->when($storeId, fn ($q) => $q->where('retail_transactions.store_id', $storeId))
            ->selectRaw('SUM(transaction_items.qty * products.cost_price) as total_cogs')
            ->value('total_cogs') ?? 0;

        $grossProfit = $revenue - (float) $cogs;
        $netProfit = $grossProfit - $expenses;

        return [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'revenue' => $revenue,
            'cogs' => (float) $cogs,
            'gross_profit' => $grossProfit,
            'expenses' => $expenses,
            'net_profit' => $netProfit,
        ];
    }
}
