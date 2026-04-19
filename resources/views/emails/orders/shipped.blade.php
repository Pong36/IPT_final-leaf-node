<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Shipped</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #2E7D32;">Leaf & Node</h1>
        </div>

        <h2>Your Order Has Shipped!</h2>

        <p>Dear {{ $order->user->name }},</p>

        <p>Your plant order <strong>#{{ $order->order_number }}</strong> has been shipped and is on its way.</p>

        <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h3 style="margin-top: 0;">Shipping Details</h3>
            <p>
                <strong>Shipping Address:</strong><br>
                {{ $order->shipping_address }}<br>
                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}<br>
                Phone: {{ $order->shipping_phone }}
            </p>

            <p><strong>Shipped Date:</strong> {{ optional($order->shipped_at)->format('F j, Y') }}</p>
        </div>

        <h3>Order Summary</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #4CAF50; color: white;">
                    <th style="padding: 10px; text-align: left;">Item</th>
                    <th style="padding: 10px; text-align: right;">Qty</th>
                    <th style="padding: 10px; text-align: right;">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px;">{{ $item->plant->name }}</td>
                        <td style="padding: 10px; text-align: right;">{{ $item->quantity }}</td>
                        <td style="padding: 10px; text-align: right;">${{ number_format($item->unit_price, 2) }}</td>
                    </tr>
                @endforeach
                <tr style="font-weight: bold;">
                    <td colspan="2" style="padding: 10px; text-align: right;">Total:</td>
                    <td style="padding: 10px; text-align: right;">${{ number_format($order->total_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 30px; padding: 20px; background-color: #E8F5E9; border-radius: 5px;">
            <h3 style="margin-top: 0; color: #2E7D32;">Care Instructions</h3>
            <p>Remember to review each plant's care guide so your new plants settle in well.</p>
            <p>You can use the plant tag QR code or visit your order history to find the care details again.</p>
        </div>

        <p>Thank you for choosing Leaf & Node.</p>

        <p>Happy growing,<br>The Leaf & Node Team</p>

        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #999; text-align: center;">
            <p>&copy; {{ date('Y') }} Leaf & Node Plant Shop. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
