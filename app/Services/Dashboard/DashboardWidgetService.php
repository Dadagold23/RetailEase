<?php

namespace App\Services\Dashboard;

use App\Models\Expense;
use App\Models\Product;
use App\Models\RetailTransaction;

class DashboardWidgetService
{
    public function getWidgetsForUser($user): array
    {
        $tenantId = $user->tenant_id;

        $salesQuery = RetailTransaction::query()->where('transaction_type', 'sale');
        $expenseQuery = Expense::query();
        $productQuery = Product::query();

        if ($user->role?->slug !== 'super-admin') {
            $salesQuery->where('tenant_id', $tenantId);
            $expenseQuery->where('tenant_id', $tenantId);
            $productQuery->where('tenant_id', $tenantId);
        }

        $widgets = [
            [
                'title' => 'Total Sales',
                'value' => number_format((float) $salesQuery->sum('total_amount'), 2),
            ],
            [
                'title' => 'Products',
                'value' => $productQuery->count(),
            ],
        ];

        if ($user->hasPermission('expenses.manage')) {
            $widgets[] = [
                'title' => 'Expenses',
                'value' => number_format((float) $expenseQuery->sum('amount'), 2),
            ];
        }

        if ($user->hasPermission('reports.profitloss')) {
            $widgets[] = [
                'title' => 'Transactions',
                'value' => RetailTransaction::query()
                    ->when($user->role?->slug !== 'super-admin', fn ($q) => $q->where('tenant_id', $tenantId))
                    ->count(),
            ];
        }

        return $widgets;
    }
}
