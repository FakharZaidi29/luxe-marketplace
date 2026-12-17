<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Georgia, serif; background:#faf8f5; margin:0; padding:40px 20px; color:#1a1a1a;">
    <div style="max-width:560px; margin:0 auto; background:#ffffff; border:1px solid #e5e5e5; padding:40px;">
        <div style="font-size:24px; letter-spacing:4px; margin-bottom:24px;">LUX<span style="color:#b8860b;">E</span></div>

        <h1 style="font-size:20px; margin:0 0 8px;">Thank you for your order, {{ $order->name }}!</h1>
        <p style="font-family:Arial, sans-serif; font-size:14px; color:#555; line-height:1.6;">
            We've received your order <strong>#{{ $order->order_number }}</strong> and it's now being processed.
        </p>

        <table style="width:100%; border-collapse:collapse; margin-top:24px; font-family:Arial, sans-serif; font-size:14px;">
            <thead>
                <tr>
                    <th style="text-align:left; border-bottom:1px solid #ddd; padding:8px 4px; color:#888; font-size:11px; text-transform:uppercase;">Item</th>
                    <th style="text-align:right; border-bottom:1px solid #ddd; padding:8px 4px; color:#888; font-size:11px; text-transform:uppercase;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td style="padding:8px 4px; border-bottom:1px solid #f0f0f0;">{{ $item->product_name }} &times; {{ $item->quantity }}</td>
                        <td style="padding:8px 4px; border-bottom:1px solid #f0f0f0; text-align:right;">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="text-align:right; margin-top:16px; font-family:Arial, sans-serif; font-size:18px; font-weight:bold;">
            Total: ${{ number_format($order->total, 2) }}
        </div>

        <p style="font-family:Arial, sans-serif; font-size:13px; color:#888; margin-top:30px;">
            Shipping to: {{ $order->address }}{{ $order->city ? ', '.$order->city : '' }}<br>
            Payment method: {{ $order->payment_method === 'card' ? 'Credit/Debit Card' : 'Cash on Delivery' }}
        </p>

        <p style="font-family:Arial, sans-serif; font-size:12px; color:#aaa; margin-top:30px;">
            — The Luxe Marketplace Team
        </p>
    </div>
</body>
</html>
