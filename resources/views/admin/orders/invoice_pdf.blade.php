<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->order_id }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
            padding-bottom: 80px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #primary;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            color: #2c3e50;
            letter-spacing: 1px;
        }
        .header p {
            margin: 5px 0 0;
            color: #7f8c8d;
        }
        .invoice-details {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .invoice-details td {
            vertical-align: top;
            width: 50%;
        }
        .info-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #e9ecef;
        }
        .info-label {
            font-weight: bold;
            color: #495057;
            display: inline-block;
            width: 100px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table th, .table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }
        .table th.text-left, .table td.text-left {
            text-align: left;
        }
        .table th {
            background-color: #2c3e50;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals-table {
            width: 40%;
            margin-left: auto;
            border-collapse: collapse;
        }
        .totals-table th, .totals-table td {
            padding: 8px 12px;
            text-align: left;
        }
        .totals-table th {
            color: #495057;
            font-weight: bold;
            width: 40%;
        }
        .totals-table td {
            text-align: right;
        }
        .grand-total {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            border-top: 2px solid #2c3e50;
            padding-top: 10px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            color: #7f8c8d;
            font-size: 12px;
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
            padding-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>ARCHIPELAGO JAYA NUSANTARA</h1>
        <p>Your Trusted Coffee Partner</p>
    </div>

    <table class="invoice-details">
        <tr>
            <td>
                <div class="info-box">
                    <h3 style="margin-top: 0; color: #2c3e50; border-bottom: 1px solid #ccc; padding-bottom: 5px;">INVOICE TO:</h3>
                    <p style="margin: 5px 0;"><strong>{{ $order->customer->name ?? '-' }}</strong></p>
                    <p style="margin: 5px 0;">({{ $order->customer->phone_code ?? '+62' }}) {{ $order->customer->phone ?? '-' }}</p>
                    <p style="margin: 5px 0;">{{ $order->customer->email ?? '-' }}</p>
                    <p style="margin: 5px 0;">{{ $order->customer->address ?? '-' }}</p>
                </div>
            </td>
            <td style="padding-left: 20px;">
                <div class="info-box">
                    <h3 style="margin-top: 0; color: #2c3e50; border-bottom: 1px solid #ccc; padding-bottom: 5px;">ORDER DETAILS:</h3>
                    <table style="width: 100%; border-collapse: collapse; margin-top: 5px;">
                        <tr>
                            <td style="width: 80px; font-weight: bold; color: #495057; padding: 2px 0;">Order ID:</td>
                            <td style="padding: 2px 0;">{{ $order->order_id }}</td>
                        </tr>
                        <tr>
                            <td style="width: 80px; font-weight: bold; color: #495057; padding: 2px 0;">Date:</td>
                            <td style="padding: 2px 0;">{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="45%" class="text-left">Product Name</th>
                <th width="15%" class="text-center">Size</th>
                <th width="10%" class="text-center">Qty</th>
                <th width="25%" class="text-center">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-left">
                    <strong>{{ $item->product_name }} - {{ $item->product_variant }}</strong>
                </td>
                <td class="text-center">
                    {{ $item->size ?? '-' }}
                </td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-center">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <th>Subtotal:</th>
            <td>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($order->shipping > 0)
        <tr>
            <th>Shipping:</th>
            <td>Rp {{ number_format($order->shipping, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if($order->tax > 0)
        <tr>
            <th>Tax ({{ $taxSettings->tax_name ?? 'GST' }} {{ $taxSettings->tax_percentage ?? 11 }}%):</th>
            <td>Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <th class="grand-total">Total Bill:</th>
            <td class="grand-total">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>&copy; {{ date('Y') }} Archipelago Jaya Nusantara. All rights reserved.</p>
    </div>

</body>
</html>
