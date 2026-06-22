<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Store;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    public function index()
    {
        $adjustments = StockAdjustment::forCurrentTenant()
            ->with(['product', 'store', 'user'])
            ->latest()
            ->paginate(15);

        return view('admin.stock-adjustments.index', compact('adjustments'));
    }

    public function create()
    {
        $adjustment = new StockAdjustment();
        $products = Product::forCurrentTenant()->orderBy('name')->get();
        $stores = Store::forCurrentTenant()->orderBy('name')->get();

        return view('admin.stock-adjustments.create', compact('adjustment', 'products', 'stores'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => ['nullable', 'exists:stores,id'],
            'product_id' => ['required', 'exists:products,id'],
            'adjustment_type' => ['required', 'in:increase,decrease,set'],
            'quantity' => ['required', 'integer', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::forCurrentTenant()->lockForUpdate()->findOrFail($validated['product_id']);
            $oldQty = (int) $product->stock_qty;

            $newQty = match ($validated['adjustment_type']) {
                'increase' => $oldQty + (int) $validated['quantity'],
                'decrease' => max(0, $oldQty - (int) $validated['quantity']),
                'set' => (int) $validated['quantity'],
            };

            $product->update(['stock_qty' => $newQty]);

            StockAdjustment::create([
                'tenant_id' => auth()->user()->tenant_id,
                'store_id' => $validated['store_id'] ?? null,
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'adjustment_type' => $validated['adjustment_type'],
                'quantity' => (int) $validated['quantity'],
                'old_quantity' => $oldQty,
                'new_quantity' => $newQty,
                'reason' => $validated['reason'] ?? null,
            ]);
        });

        return redirect()->route('admin.stock-adjustments.index')->with('success', 'Stock adjusted successfully.');
    }

    public function show(StockAdjustment $stockAdjustment)
    {
        $stockAdjustment->load(['product', 'store', 'user']);
        return view('admin.stock-adjustments.show', compact('stockAdjustment'));
    }
}
