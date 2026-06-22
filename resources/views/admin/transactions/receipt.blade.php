<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - {{ $transaction->transaction_ref }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #111; margin: 20px; }
        .receipt { max-width: 420px; margin: 0 auto; }
        .text-center { text-align: center; }
        .mb-10 { margin-bottom: 10px; }
        .mb-20 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px 0; border-bottom: 1px dashed #ccc; text-align: left; }
        .right { text-align: right; }
        .totals td { border-bottom: none; }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <div class="text-center mb-20">
            <h2>{{ $transaction->store->name ?? 'RetailEase Store' }}</h2>
            <p>{{ $transaction->store->address ?? '' }}</p>
            <p>Receipt: {{ $transaction->transaction_ref }}</p>
            <p>{{ $transaction->transacted_at?->format('Y-m-d H:i:s') }}</p>
        </div>

        <table class="mb-20">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="right">Qty</th>
                    <th class="right">Price</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="right">{{ $item->qty }}</td>
                        <td class="right">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="right">{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals">
            <tr>
                <td>Subtotal</td>
                <td class="right">{{ number_format($transaction->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td>Tax</td>
                <td class="right">{{ number_format($transaction->tax_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Discount</td>
                <td class="right">{{ number_format($transaction->discount_amount, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td class="right"><strong>{{ number_format($transaction->total_amount, 2) }}</strong></td>
            </tr>
        </table>

        <div class="text-center mb-10" style="margin-top:20px;">
            <p>Payment Method: {{ $transaction->payment_method ?? 'N/A' }}</p>
            <p>Thank you for shopping with us.</p>
        </div>
    </div>
</body>
</html>
