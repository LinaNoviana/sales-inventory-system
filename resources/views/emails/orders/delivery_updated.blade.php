<!DOCTYPE html>
<html>
<head>
    <title>Order Delivery Update - Archipelago Jaya Nusantara</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="color: #1a1210;">Archipelago Jaya Nusantara</h2>
    </div>

    <div style="background-color: #f9f9f9; padding: 20px; border-radius: 8px;">
        <p>Dear <strong>{{ $order->customer->name ?? 'Customer' }}</strong>,</p>

        <p style="color: #28a745; font-size: 18px; font-weight: bold;">Order Delivery Update</p>
        <p>There's an update regarding your order <strong>#{{ $order->order_id }}</strong>.</p>
        
        <div style="background-color: #ffffff; padding: 15px; border-radius: 6px; margin: 20px 0; border: 1px solid #ddd;">
            <p style="margin: 0 0 10px 0;"><strong>Status:</strong> {{ ucfirst($delivery->delivery_status ?? $order->status) }}</p>
            @if(strtolower($delivery->delivery_status) === 'shipped')
                <p style="margin: 0 0 10px 0;"><strong>Shipping Service:</strong> {{ $delivery->delivery_type ?? '-' }}</p>
            @else
                <p style="margin: 0 0 10px 0;"><strong>Location:</strong> {{ $delivery->delivery_type ?? '-' }}</p>
            @endif
            @if(!empty($delivery->delivery_resi))
                <p style="margin: 0 0 10px 0;"><strong>Tracking Number:</strong> <span style="font-family: monospace; background-color: #f1f1f1; padding: 2px 6px; border-radius: 4px; border: 1px solid #ccc; font-weight: bold; font-size: 14px;">{{ $delivery->delivery_resi }}</span></p>
                @if($delivery->tracking_url)
                    <p style="margin: 0 0 10px 0;"><strong>Tracking Link:</strong> <a href="{{ $delivery->tracking_url }}" target="_blank" style="color: #f59e0b; font-weight: bold; text-decoration: none;">Track Package ({{ $delivery->delivery_type }}) &rarr;</a></p>
                @endif
            @endif
            @if(!empty($delivery->delivery_note))
                <p style="margin: 0;"><strong>Note:</strong> {{ $delivery->delivery_note }}</p>
            @endif
        </div>

        <h3 style="margin-top: 25px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Order Summary</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr>
                    <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: left;">Item</th>
                    <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">Qty</th>
                    <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: right;">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $item->product_name }} - {{ $item->product_variant }} ({{ $item->size }})</td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: center;">{{ $item->quantity }}</td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="2" style="padding: 10px; text-align: right; font-weight: bold;">Total</td>
                    <td style="padding: 10px; text-align: right; font-weight: bold;">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <p style="text-align: center; margin-top: 30px;">
            <a href="{{ route('customer.login') }}" style="background-color: #f59e0b; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">Login to View Complete Details</a>
        </p>
    </div>

    <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; font-size: 12px; color: #666; text-align: center;">
        <p>This is an automated message, please do not reply directly to this email.</p>
        <p>&copy; {{ date('Y') }} Archipelago Jaya Nusantara. All rights reserved.</p>
    </div>

</body>
</html>
