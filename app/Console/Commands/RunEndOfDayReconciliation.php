<?php

namespace App\Console\Commands;

use App\Models\CashierShift;
use App\Models\Reconciliation;
use App\Models\RetailTransaction;
use Illuminate\Console\Command;

class RunEndOfDayReconciliation extends Command
{
    protected $signature = 'retailease:end-of-day {date?}';
    protected $description = 'Generate end-of-day reconciliation records';

    public function handle(): int
    {
        $date = $this->argument('date') ?: now()->toDateString();

        $shifts = CashierShift::whereDate('opened_at', $date)->get();

        foreach ($shifts as $shift) {
            $expectedSales = RetailTransaction::where('tenant_id', $shift->tenant_id)
                ->where('store_id', $shift->store_id)
                ->whereDate('transacted_at', $date)
                ->where('transaction_type', 'sale')
                ->sum('total_amount');

            $expectedCash = RetailTransaction::where('tenant_id', $shift->tenant_id)
                ->where('store_id', $shift->store_id)
                ->whereDate('transacted_at', $date)
                ->where('transaction_type', 'sale')
                ->where('payment_method', 'cash')
                ->sum('total_amount');

            Reconciliation::firstOrCreate(
                [
                    'tenant_id' => $shift->tenant_id,
                    'store_id' => $shift->store_id,
                    'cashier_shift_id' => $shift->id,
                    'business_date' => $date,
                ],
                [
                    'user_id' => $shift->user_id,
                    'expected_sales' => $expectedSales,
                    'actual_sales' => $expectedSales,
                    'expected_cash' => $expectedCash,
                    'actual_cash' => $shift->closing_cash ?? 0,
                    'cash_variance' => (float) ($shift->closing_cash ?? 0) - (float) $expectedCash,
                    'status' => 'closed',
                ]
            );
        }

        $this->info("End-of-day reconciliation completed for {$date}.");

        return self::SUCCESS;
    }
}
