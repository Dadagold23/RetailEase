<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Store;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::latest()->paginate(15);
        $suppliers = Supplier::orderBy('name')->get();
            
        return view('admin.purchase-orders.index', compact('purchaseOrders', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::where('tenant_id', auth()->user()->tenant_id)
        ->orderBy('name')->get();
        
        return view('admin.purchase-orders.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => ['nullable', 'exists:stores,id'],
            'supplier_name' => ['required', 'string', 'max:255'],
            'order_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::forCurrentTenant()->findOrFail($item['product_id']);
                $lineTotal = $item['qty'] * $item['unit_cost'];
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'qty' => $item['qty'],
                    'unit_cost' => $item['unit_cost'],
                    'line_total' => $lineTotal,
                ];
            }

            $purchaseOrder = PurchaseOrder::create([
                'tenant_id' => auth()->user()->tenant_id,
                'store_id' => $validated['store_id'] ?? null,
                'user_id' => auth()->id(),
                'po_number' => 'PO-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'supplier_name' => $validated['supplier_name'],
                'subtotal' => $subtotal,
                'tax_amount' => 0,
                'total_amount' => $subtotal,
                'status' => 'draft',
                'order_date' => $validated['order_date'] ?? now()->toDateString(),
                'notes' => $validated['notes'] ?? null,
                'supplier_id' => $validated['supplier_id'],
                'supplier_name' => \App\Models\Supplier::forCurrentTenant()->findOrFail($validated['supplier_id'])->name,

            ]);
            
                $suppliers = \App\Models\Supplier::forCurrentTenant()->orderBy('name')->get();
                
                return view('admin.purchase-orders.create', compact('purchaseOrder', 'products', 'stores', 'suppliers'));
                foreach ($itemsData as $itemData) {
                    $purchaseOrder->items()->create($itemData);
                }
            });

        return redirect()->route('admin.purchase-orders.index')->with('success', 'Purchase order created successfully.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['items.product', 'store', 'user']);
        return view('admin.purchase-orders.show', compact('purchaseOrder'));
    }

    public function receive(PurchaseOrder $purchaseOrder)
    {
        abort_unless($purchaseOrder->status !== 'received', 400, 'Purchase order already received.');

        DB::transaction(function () use ($purchaseOrder) {
            $purchaseOrder->load('items.product');

            foreach ($purchaseOrder->items as $item) {
                $product = $item->product;
                $product->increment('stock_qty', $item->qty);
            }

            $purchaseOrder->update([
                'status' => 'received',
                'received_date' => now()->toDateString(),
            ]);
        });

        return redirect()->route('admin.purchase-orders.show', $purchaseOrder)->with('success', 'Purchase order received and stock updated.');
    }
}
