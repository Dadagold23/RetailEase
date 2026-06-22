<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Refund;
use App\Models\RetailTransaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index()
    {
        $shift = CashierShift::query()
            ->where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest()
            ->first();

        if (! $shift) {
            return redirect()->route('pos.openShiftForm');
        }

        $products = Product::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $customers = Customer::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('pos.index', [
            'products' => $products,
            'customers' => $customers,
            'shift' => $shift,
            'openShift' => $shift,
        ]);
    }

    public function openShiftForm()
    {
        return view('pos.open-shift');
    }

    public function openShift(Request $request)
    {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'device_id' => ['nullable', 'exists:devices,id'],
            'opening_cash' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $existing = CashierShift::query()
            ->where('user_id', auth()->id())
            ->where('status', 'open')
            ->exists();

        abort_if($existing, 400, 'You already have an open shift.');

        $tenantId = auth()->user()->tenant_id ?? 1;

        CashierShift::create([
            'tenant_id' => $tenantId,
            'store_id' => $validated['store_id'],
            'device_id' => $validated['device_id'] ?? 1,
            'user_id' => auth()->id(),
            'opening_cash' => $validated['opening_cash'],
            'opened_at' => now(),
            'status' => 'open',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('pos.index')->with('success', 'Shift opened successfully.');
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'payment_method' => ['required', 'string', 'max:100'],
            'cash_received' => ['nullable', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        $openShift = CashierShift::query()
            ->where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest()
            ->first();

        abort_if(! $openShift, 400, 'Open a shift before checkout.');

        $transaction = null;

        DB::transaction(function () use ($validated, $openShift, &$transaction) {
            $subtotal = 0;
            $taxAmount = 0;
            $discount = (float) ($validated['discount_amount'] ?? 0);
            $lineItems = [];

            foreach ($validated['items'] as $row) {
                $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                $qty = (int) $row['qty'];

                abort_if($qty > (int) $product->stock_qty, 422, "Insufficient stock for {$product->name}. Available: {$product->stock_qty}");

                $unitPrice = (float) ($product->selling_price ?? $product->price ?? 0);
                $productTaxRate = (float) ($product->tax_rate ?? 0);

                $lineSub = $unitPrice * $qty;
                $lineTax = $lineSub * ($productTaxRate / 100);
                $lineTotal = $lineSub + $lineTax;

                $subtotal += $lineSub;
                $taxAmount += $lineTax;

                $lineItems[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'tax_amount' => $lineTax,
                    'total_price' => $lineTotal,
                ];
            }

            $total = max(0, ($subtotal + $taxAmount) - $discount);

            $transaction = RetailTransaction::create([
                'tenant_id' => auth()->user()->tenant_id ?? 1,
                'store_id' => $openShift->store_id,
                'device_id' => $openShift->device_id ?? 1,
                'cashier_id' => auth()->id(),
                'transaction_ref' => 'SALE-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
                'transaction_type' => 'sale',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discount,
                'total_amount' => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid',
                'sync_status' => 'local',
                'payload_json' => $validated,
                'transacted_at' => now(),
                'customer_id' => $validated['customer_id'] ?? null,
            ]);

            foreach ($lineItems as $item) {
                TransactionItem::create([
                    'retail_transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'tax_amount' => $item['tax_amount'],
                    'total_price' => $item['total_price'],
                ]);

                $item['product']->update([
                    'stock_qty' => max(0, ((int) $item['product']->stock_qty - (int) $item['qty'])),
                ]);
            }

            if (! empty($validated['customer_id'])) {
                $pointsEarned = (int) floor($total / 1000);

                if ($pointsEarned > 0) {
                    Customer::where('id', $validated['customer_id'])
                        ->increment('loyalty_points', $pointsEarned);
                }
            }
        });

        return redirect()
            ->route('pos.index')
            ->with('success', 'Sale completed successfully.');
    }

    public function closeShift(Request $request)
    {
        $validated = $request->validate([
            'closing_cash' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $shift = CashierShift::query()
            ->where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest()
            ->firstOrFail();

        $cashSales = RetailTransaction::query()
            ->where('cashier_id', auth()->id())
            ->where('store_id', $shift->store_id)
            ->where('payment_method', 'cash')
            ->whereBetween('transacted_at', [$shift->opened_at, now()])
            ->sum('total_amount');

        $expectedCash = (float) $shift->opening_cash + (float) $cashSales;
        $closingCash = (float) $validated['closing_cash'];

        $shift->update([
            'closing_cash' => $closingCash,
            'expected_cash' => $expectedCash,
            'cash_difference' => $closingCash - $expectedCash,
            'closed_at' => now(),
            'status' => 'closed',
            'notes' => $validated['notes'] ?? $shift->notes,
        ]);

        return redirect()->route('pos.index')->with('success', 'Shift closed successfully.');
    }

    public function refund(Request $request, RetailTransaction $transaction)
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
            'refund_type' => ['required', 'in:full,partial'],
            'items' => ['nullable', 'array'],
            'items.*.transaction_item_id' => ['required_with:items', 'exists:transaction_items,id'],
            'items.*.qty' => ['required_with:items', 'numeric', 'min:0.01'],
        ]);

        abort_if($transaction->transaction_type !== 'sale', 400, 'Only sale transactions can be refunded.');

        DB::transaction(function () use ($transaction, $validated) {
            $refundAmount = 0;
            $refundedItems = [];

            $transaction->load('items');

            if ($validated['refund_type'] === 'full') {
                foreach ($transaction->items as $item) {
                    if ($item->product_id) {
                        $product = Product::lockForUpdate()->find($item->product_id);
                        if ($product) {
                            $product->increment('stock_qty', (int) $item->qty);
                        }
                    }

                    $refundAmount += (float) $item->total_price;
                    $refundedItems[] = [
                        'transaction_item_id' => $item->id,
                        'qty' => $item->qty,
                        'amount' => $item->total_price,
                    ];
                }
            } else {
                foreach ($validated['items'] ?? [] as $row) {
                    $item = $transaction->items->firstWhere('id', $row['transaction_item_id']);
                    if (! $item) {
                        continue;
                    }

                    $qty = min((float) $row['qty'], (float) $item->qty);
                    $unitGross = ((float) $item->total_price) / max((float) $item->qty, 1);
                    $lineRefund = round($unitGross * $qty, 2);

                    if ($item->product_id) {
                        $product = Product::lockForUpdate()->find($item->product_id);
                        if ($product) {
                            $product->increment('stock_qty', (int) $qty);
                        }
                    }

                    $refundAmount += $lineRefund;
                    $refundedItems[] = [
                        'transaction_item_id' => $item->id,
                        'qty' => $qty,
                        'amount' => $lineRefund,
                    ];
                }
            }

            Refund::create([
                'tenant_id' => $transaction->tenant_id,
                'store_id' => $transaction->store_id,
                'retail_transaction_id' => $transaction->id,
                'cashier_id' => auth()->id(),
                'refund_ref' => 'REF-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
                'refund_type' => $validated['refund_type'],
                'refund_amount' => $refundAmount,
                'reason' => $validated['reason'] ?? null,
                'items_json' => $refundedItems,
                'status' => 'processed',
                'refunded_at' => now(),
            ]);
        });

        return back()->with('success', 'Refund processed successfully.');
    }
}
