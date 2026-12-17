<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Georgia, 'Times New Roman', serif; color: #1a1a1a; margin: 0; padding: 40px; }
        .wrap { max-width: 720px; margin: 0 auto; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1a1a1a; padding-bottom: 20px; margin-bottom: 30px; }
        .brand { font-size: 28px; letter-spacing: 4px; }
        .brand .gold { color: #b8860b; }
        .meta { text-align: right; font-family: Arial, sans-serif; font-size: 13px; color: #555; }
        .meta strong { color: #1a1a1a; }
        h2 { font-size: 13px; text-transform: uppercase; letter-spacing: 2px; color: #888; margin: 30px 0 8px; font-family: Arial, sans-serif; }
        .addr { font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-family: Arial, sans-serif; font-size: 14px; }
        th { text-align: left; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; color: #888; border-bottom: 1px solid #ddd; padding: 8px 4px; }
        td { padding: 10px 4px; border-bottom: 1px solid #eee; }
        .right { text-align: right; }
        .totals { font-family: Arial, sans-serif; margin-top: 10px; margin-left: auto; width: 260px; }
        .totals div { display: flex; justify-content: space-between; padding: 5px 0; font-size: 14px; }
        .totals .grand { border-top: 2px solid #1a1a1a; margin-top: 6px; padding-top: 10px; font-size: 18px; font-weight: bold; }
        .status { display: inline-block; font-family: Arial, sans-serif; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; padding: 4px 10px; border: 1px solid #1a1a1a; margin-top: 4px; }
        .no-print { text-align: center; margin-bottom: 24px; font-family: Arial, sans-serif; }
        .no-print button { background: #1a1a1a; color: #fff; border: none; padding: 10px 24px; font-size: 12px; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; }
        .no-print a { margin-left: 12px; font-size: 12px; color: #555; text-decoration: none; }
        footer { margin-top: 50px; text-align: center; font-family: Arial, sans-serif; font-size: 12px; color: #999; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Download / Print Invoice</button>
        <a href="{{ route('orders.history') }}">&larr; Back to My Orders</a>
    </div>

    <div class="wrap">
        <div class="top">
            <div class="brand">LUX<span class="gold">E</span></div>
            <div class="meta">
                <div><strong>Invoice #{{ $order->order_number }}</strong></div>
                <div>{{ $order->created_at->format('d M Y') }}</div>
                <div class="status">{{ ucfirst($order->status) }}</div>
            </div>
        </div>

        <h2>Billed To</h2>
        <div class="addr">
            {{ $order->name }}<br>
            {{ $order->email }}<br>
            @if ($order->phone) {{ $order->phone }}<br> @endif
            {{ $order->address }}@if ($order->city), {{ $order->city }}@endif
        </div>

        <h2>Payment Method</h2>
        <div class="addr">{{ $order->payment_method === 'card' ? 'Credit / Debit Card' : 'Cash on Delivery' }}</div>

        <h2>Order Items</h2>
        <table>
            <thead>
                <tr><th>Item</th><th class="right">Price</th><th class="right">Qty</th><th class="right">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="right">${{ number_format($item->price, 2) }}</td>
                        <td class="right">{{ $item->quantity }}</td>
                        <td class="right">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div><span>Subtotal</span><span>${{ number_format($order->subtotal ?? $order->total, 2) }}</span></div>
            @if ($order->discount_amount > 0)
                <div><span>Discount {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</span><span>-${{ number_format($order->discount_amount, 2) }}</span></div>
            @endif
            <div class="grand"><span>Total</span><span>${{ number_format($order->total, 2) }}</span></div>
        </div>

        <footer>Thank you for shopping with Luxe Marketplace.</footer>
    </div>
</body>
</html>
