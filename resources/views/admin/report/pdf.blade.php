<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Report</title>
    <style>
        @page { size: landscape; margin: 15mm; }
        body { font-family: 'Times New Roman', Times, serif; padding: 0; margin: 0; color: #000; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 15px; }
        .header h2 { margin: 0 0 5px 0; padding: 0; font-size: 28px; text-transform: uppercase; }
        .header p { color: #333; margin: 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 13px; }
        th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; text-align: center; font-size: 15px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .summary-box { margin-top: 30px; border: 1px solid #000; padding: 15px; width: 300px; float: right; page-break-inside: avoid; }
        .summary-box p { margin: 5px 0; font-size: 14px; }
        .clear { clear: both; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>Detailed Sales Statements</h2>
        @if(request('start_date') && request('end_date'))
            <p>Period: {{ date('d M Y', strtotime(request('start_date'))) }} - {{ date('d M Y', strtotime(request('end_date'))) }}</p>
        @else
            <p>Period: Full Summary Statement</p>
        @endif
    </div>
    
    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="10%">Order ID</th>
                <th width="12%">Date</th>
                <th width="15%">Customer</th>
                <th width="20%">Item</th>
                <th width="5%">Qty</th>
                <th width="15%">Unit Price</th>
                <th width="20%">Total</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($orders as $order)
                @php 
                    $itemsCount = $order->orderItems->count(); 
                    $rowspan = $itemsCount > 0 ? $itemsCount : 1;
                @endphp
                
                @if($itemsCount == 0)
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td class="text-center">{{ $order->order_id }}</td>
                        <td class="text-center">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-center">{{ $order->customer->name ?? '-' }}</td>
                        <td class="text-center">-</td>
                        <td class="text-center">0</td>
                        <td class="text-center">-</td>
                        <td class="text-center">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                @else
                    @foreach($order->orderItems as $idx => $item)
                        <tr>
                            @if($idx == 0)
                                <td class="text-center" rowspan="{{ $rowspan }}">{{ $no++ }}</td>
                                <td class="text-center" rowspan="{{ $rowspan }}">{{ $order->order_id }}</td>
                                <td class="text-center" rowspan="{{ $rowspan }}">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td class="text-center" rowspan="{{ $rowspan }}">{{ $order->customer->name ?? '-' }}</td>
                            @endif
                            <td>{{ $item->product->name ?? 'Unknown Product' }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-center">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @endif
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">No sales data available for the selected period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <p><strong>Total Orders:</strong> <span style="float: right;">{{ $orders->count() }} Orders</span></p>
        <p><strong>Subtotal:</strong> <span style="float: right;">Rp {{ number_format($orders->sum('subtotal'), 0, ',', '.') }}</span></p>
        <p><strong>Tax ({{ $taxName ?? 'GST' }} {{ $taxRate ?? 11 }}%):</strong> <span style="float: right;">Rp {{ number_format($orders->sum('tax'), 0, ',', '.') }}</span></p>
        <p><strong>Shipping / Other Fees:</strong> <span style="float: right;">Rp {{ number_format($orders->sum('shipping'), 0, ',', '.') }}</span></p>
        <div style="border-top: 1px solid #000; margin-top: 10px; padding-top: 5px;">
            <p><strong>Total Revenue:</strong> <span style="float: right;">Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</span></p>
        </div>
    </div>
    <div class="clear"></div>
</body>
</html>
