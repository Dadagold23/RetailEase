<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Order {{ $purchaseOrder->po_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; margin: 24px; }
        .container { max-width: 900px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .right { text-align: right; }
    </style>
</head>
<body onload="window.print()">
<div class="container">
    <h2>Purchase Order</h2>
    <p><strong>PO Number:</strong> {{ $purchaseOrder->po_number }}</p>
    <p><strong>Supplier:</strong> {{ $purchaseOrder->supplier_name }}</p>
    <p><strong>Date:</strong> {{ $purchaseOrder->order_date?->format('Y-m-d') }}</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Unit Cost</th>
                <th>Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchaseOrder->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->qty }}</td>
                    <td class="right">{{ number_format($item->unit_cost, 2) }}</td>
                    <td class="right">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="right"><strong>Total:</strong> {{ number_format($purchaseOrder->total_amount, 2) }}</p>
</div>
</body>
</html>
