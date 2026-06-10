@extends('layouts.sales')

@section('content')

@php
    $isBusinessCustomer = $order->customer && $order->customer->type === 'business';
    $salesFullName = '-';
    if (isset($order->customer) && isset($order->customer->employee_id)) {
        $salesRep = \App\Models\Employee::find($order->customer->employee_id);
        if ($salesRep) $salesFullName = $salesRep->name;
    }
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark mb-0">Order {{ $order->order_id }}</h4>
    <a href="{{ route('sales.orders.history') }}" class="btn btn-outline-secondary btn-sm fw-bold px-3" style="border-radius: 8px;">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row g-4">
    @if($order->status == 'cancelled')
    <div class="col-12">
        <div class="alert alert-danger d-flex align-items-center mb-0" role="alert" style="border-radius: 12px; border-left: 5px solid #dc3545;">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Order Cancelled by Admin</h6>
                <div class="small">Reason: <strong>{{ $order->cancel_reason ?? 'No reason provided.' }}</strong></div>
            </div>
        </div>
    </div>
    @endif
    
    {{-- LEFT: Items + Totals --}}
    <div class="col-lg-8">
        
        <div class="card-white p-0 mb-4">
            <div class="p-4 border-bottom border-light d-flex justify-content-between">
                <h6 class="fw-bold m-0">All Item</h6>
            </div>
            
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-muted small text-uppercase">
                            <th class="ps-4 py-3">Product Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th class="text-end pe-4">Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->orderItems as $item)
                            @php $p = $item->variant?->product; @endphp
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
                                <td class="fw-bold">{{ number_format($item->quantity) }}</td>
                                <td class="fw-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-end pe-4 fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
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

        @if($order->notes)
        <div class="card-white p-4 mb-4">
            <h6 class="fw-bold mb-3">Order Notes</h6>
            <p class="text-muted small mb-0">{{ $order->notes }}</p>
        </div>
        @endif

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

    {{-- RIGHT: Summary Cards --}}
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
                        <div class="text-muted"><i class="bi bi-telephone-fill me-1" style="font-size: 0.75rem;"></i> {{ $order->customer->phone }}</div>
                    @endif
                    @if($order->customer->email)
                        <div class="text-muted"><i class="bi bi-envelope-fill me-1" style="font-size: 0.75rem;"></i> {{ $order->customer->email }}</div>
                    @endif
                </div>
                @endif
            </div>
            @if($salesFullName !== '-')
            <div class="mb-3">
                <small class="text-muted d-block">Sales Representative</small>
                <span class="fw-bold text-dark">{{ $salesFullName }}</span>
            </div>
            @endif
            <div class="mb-2 d-flex justify-content-between">
                <small class="text-muted">Order ID</small>
                <span class="fw-bold text-dark">{{ $order->order_id }}</span>
            </div>
            <div class="mb-2 d-flex justify-content-between">
                <small class="text-muted">Date</small>
                <span class="fw-bold text-dark">{{ $order->created_at ? $order->created_at->format('d M Y') : '-' }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <small class="text-muted">Status</small>
                <span class="badge bg-light text-dark border">{{ $order->status == 'cancelled' ? 'Cancelled by Admin' : ucfirst($order->status) }}</span>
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

<style>
    .card-white { background: #fff; border-radius: 12px; box-shadow: 0 1px 8px rgba(0,0,0,.06); }
    .text-accent { color: #f59e0b; }
    .bg-success-subtle { background-color: #dcfce7 !important; color: #166534 !important; }
    .bg-warning-subtle { background-color: #fef9c3 !important; color: #854d0e !important; }
    .bg-danger-subtle  { background-color: #fee2e2 !important; color: #991b1b !important; }
    .bg-primary-subtle { background-color: #dbeafe !important; color: #1e40af !important; }
</style>

@endsection
