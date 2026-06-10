@extends('layouts.sales')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    @php
        $isBusinessCustomer = $order->customer && $order->customer->type === 'business';
    @endphp
    <h4 class="fw-bold text-dark-heading mb-0">Order {{ $order->order_id }}</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('sales.dashboard') }}" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sales.orders.history') }}" class="text-muted text-decoration-none">Orders</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>
</div>

<div class="row g-4">
    @if($order->status == 'cancelled')
    <div class="col-12">
        <div class="alert alert-danger d-flex align-items-center mb-0" role="alert" style="border-radius: 12px; border-left: 5px solid #dc3545;">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Order Cancelled</h6>
                <div class="small">Reason: <strong>{{ $order->cancel_reason ?? 'No reason provided.' }}</strong></div>
            </div>
        </div>
    </div>
    @endif
    
    @php
        $cancelTime = $order->order_created_at->copy()->addHour();
        $isUnpaid = ($order->payment->payment_status ?? 'unpaid') === 'unpaid';
        $isNotCancelled = !in_array($order->status, ['cancelled', 'delivered']);
        $now = now();
    @endphp

    @if($isUnpaid && $isNotCancelled && $now->lt($cancelTime))
    @php
        $minutesLeft = (int) $now->diffInMinutes($cancelTime);
    @endphp
    <div class="col-12">
        <div class="alert alert-warning d-flex align-items-center mb-0" role="alert" style="border-radius: 12px; border-left: 5px solid #ffc107; background: #fffcf0;">
            <i class="bi bi-clock-history fs-4 me-3 text-warning"></i>
            <div>
                <h6 class="alert-heading mb-1 fw-bold text-dark">Payment Deadline</h6>
                <div class="small text-muted">This order will be automatically cancelled in <strong>{{ $minutesLeft > 0 ? $minutesLeft . ' minutes' : 'less than 1 minute' }}</strong> if payment is not received.</div>
            </div>
        </div>
    </div>
    @endif
    
    
    <div class="col-lg-8">
        
        <div class="card-white p-0 mb-4">
            <div class="p-4 border-bottom border-light d-flex justify-content-between">
                <h6 class="fw-bold m-0">All Item</h6>
            </div>
            
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-muted small text-uppercase" style="vertical-align: middle;">
                            <th class="ps-4 py-3" style="width: 45%;">Product Name</th>
                            <th class="text-center py-3" style="width: 10%;">Quantity</th>
                            <th class="text-center py-3" style="width: 20%;">Price</th>
                            <th class="text-center pe-4 py-3" style="width: 25%; white-space: nowrap;">Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->orderItems as $item)
                            @php
                                $p = $item->variant?->product;
                            @endphp
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $p && $p->img ? asset($p->img) : 'https://via.placeholder.com/50?text=No' }}" class="rounded border" width="50" height="50" style="object-fit:cover;">
                                        <div class="ms-3">
                                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">{{ $item->product_name }} - {{ $item->product_variant }}</h6>
                                            <small class="text-muted">
                                                {{ $item->size ?? '-' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold text-center">{{ number_format($item->quantity) }}</td>
                                <td class="fw-bold text-center" style="white-space: nowrap;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="fw-bold text-center pe-4" style="white-space: nowrap;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No items.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-white p-4 mb-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2 text-muted"></i>Order Notes</h6>
            @if($order->notes)
                <p class="text-dark small mb-0" style="line-height: 1.7;">{{ $order->notes }}</p>
            @else
                <p class="text-muted small fst-italic mb-0">No notes provided for this order.</p>
            @endif
        </div>

        <div class="card-white p-4">
            <h6 class="fw-bold mb-4">Cart Totals</h6>
            <div class="d-flex justify-content-between mb-3 border-bottom border-light pb-3">
                <span class="text-muted">Subtotal:</span>
                <span class="fw-bold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-3 border-bottom border-light pb-3">
                <span class="text-muted">
                    Shipping Cost 
                    @if(isset($order->shipping) && $order->shipping > 0)
                        <span style="font-size: 0.8rem;">({{ round($order->shipping / 2500, 1) }} Km)</span>
                    @endif
                </span>
                <span class="fw-bold">Rp {{ number_format($order->shipping ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-3 border-bottom border-light pb-3">
                <span class="text-muted">Tax ({{ \Illuminate\Support\Facades\Cache::get('tax_name', 'GST') }} {{ \Illuminate\Support\Facades\Cache::get('tax_rate', 11) }}%):</span>
                <span class="fw-bold">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2">
                <span class="fw-bold fs-5 text-dark">Total Price:</span>
                <span class="fw-bold fs-4 text-accent">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

    </div>

    <div class="col-lg-4">
        
        <div class="card-white p-4 mb-4">
            <h6 class="fw-bold mb-3">Summary</h6>
            <div class="mb-3">
                <small class="text-muted d-block">Customer</small>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark">{{ $order->customer->name ?? '-' }}</span>
                    @if($isBusinessCustomer)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Business</span>
                    @else
                        <span class="badge bg-light text-secondary border rounded-pill">Personal</span>
                    @endif
                </div>
                @if($order->customer && ($order->customer->phone || $order->customer->email))
                <div class="mt-1 small">
                    @if($order->customer->phone)
                        @php
                            $phoneCode = $order->customer->phone_code ?? '';
                            if ($phoneCode && !str_starts_with($phoneCode, '+')) {
                                $phoneCode = '+' . $phoneCode;
                            }
                        @endphp
                        <div class="text-muted"><i class="bi bi-telephone-fill me-1" style="font-size: 0.75rem;"></i> {{ $phoneCode }}{{ $order->customer->phone }}</div>
                    @endif
                    @if($order->customer->email)
                        <div class="text-muted"><i class="bi bi-envelope-fill me-1" style="font-size: 0.75rem;"></i> {{ $order->customer->email }}</div>
                    @endif
                </div>
                @endif
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Sales Representative</small>
                <div class="d-flex justify-content-between align-items-center">
                    @php
                        $salesFullName = '-';
                        if (isset($order->customer) && isset($order->customer->employee_id)) {
                            $salesUser = \App\Models\Employee::find($order->customer->employee_id);
                            if ($salesUser) {
                                $salesFullName = $salesUser->name;
                            }
                        }
                    @endphp
                    <span class="fw-bold text-dark">{{ $salesFullName ?? '-' }}</span>
                </div>
            </div>
            <div class="mb-2 d-flex justify-content-between">
                <small class="text-muted">Order ID</small>
                <span class="fw-bold text-dark">{{ $order->order_id }}</span>
            </div>
            <div class="mb-2 d-flex justify-content-between">
                <small class="text-muted">Status</small>
                <span class="badge bg-light text-dark border">{{ ucfirst($order->status) }}</span>
            </div>
            @php
                $shippedDelivery = $order->deliveries->where('delivery_status', 'Shipped')->first();
                $resi = $shippedDelivery ? $shippedDelivery->delivery_resi : null;
                $trackingUrl = $shippedDelivery ? $shippedDelivery->tracking_url : null;
            @endphp
            @if($resi)
            <div class="mb-2 d-flex justify-content-between align-items-center">
                <small class="text-muted">Tracking Number</small>
                <div>
                    <span class="badge bg-light text-dark border fw-bold font-monospace" style="font-size: 0.8rem; letter-spacing: 0.5px;">{{ $resi }}</span>
                    @if($trackingUrl)
                        <a href="{{ $trackingUrl }}" target="_blank" class="ms-1 small fw-bold text-accent text-decoration-none" title="Track shipment">
                            <i class="bi bi-box-arrow-up-right ms-1"></i> Track
                        </a>
                    @endif
                </div>
            </div>
            @endif

            <hr class="my-3 border-light">

            @php
                $paymentTime = ($order->payment && $order->payment->payment_status === 'paid') ? $order->payment->payment_updated_at : null;
                $shippedTime = $shippedDelivery?->delivery_created_at;
                $deliveredTime = $order->deliveries->where('delivery_status', 'Delivered')->first()?->delivery_created_at;
            @endphp

            <div class="mb-2 d-flex justify-content-between">
                <small class="text-muted">Order Placed</small>
                <span class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $order->order_created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="mb-0 d-flex justify-content-between">
                <small class="text-muted">Payment Completed</small>
                <span class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $paymentTime ? $paymentTime->format('d M Y, H:i') : '-' }}</span>
            </div>
        </div>


        <div class="card-white p-4 mb-4">
            <h6 class="fw-bold mb-3">Shipping Address</h6>
            <p class="text-muted small mb-0" style="line-height: 1.6;">
                {{ $order->customer->address ?? '-' }}
            </p>
        </div>

        <div class="card-white p-4 mb-4">
            <h6 class="fw-bold mb-3">Payment Method</h6>
            <p class="text-muted small mb-0">
                {{ $order->payment->payment_method ?? '-' }}
            </p>
        </div>



    </div>
</div>

@endsection
