<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Georgia, serif; background:#faf8f5; margin:0; padding:40px 20px; color:#1a1a1a;">
    <div style="max-width:560px; margin:0 auto; background:#ffffff; border:1px solid #e5e5e5; padding:40px;">
        <div style="font-size:24px; letter-spacing:4px; margin-bottom:24px;">LUX<span style="color:#b8860b;">E</span></div>

        <h1 style="font-size:20px; margin:0 0 8px;">Your order status has been updated</h1>
        <p style="font-family:Arial, sans-serif; font-size:14px; color:#555; line-height:1.6;">
            Order <strong>#{{ $order->order_number }}</strong> is now:
        </p>

        <div style="display:inline-block; font-family:Arial, sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; padding:8px 18px; border:1px solid #1a1a1a; margin:12px 0 24px;">
            {{ ucfirst($order->status) }}
        </div>

        <p style="font-family:Arial, sans-serif; font-size:13px; color:#888;">
            You can view the full order details anytime from your account's order history.
        </p>

        <p style="font-family:Arial, sans-serif; font-size:12px; color:#aaa; margin-top:30px;">
            — The Luxe Marketplace Team
        </p>
    </div>
</body>
</html>
