@extends('layouts.sales')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">My Order History</h4>
        <small class="text-muted">Manage your recent orders</small>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('sales.orders.history') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-lg-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-light border-0 text-dark" placeholder="Search order ID..." style="font-size: 0.9rem; padding: 10px;">
                    </div>
                </div>
                
                <div class="col-lg-4">
                </div>

                <div class="col-lg-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold" style="border-radius: 8px; font-size: 0.9rem; padding: 10px;">
                        Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table table-custom-header align-middle mb-0" style="width: 100%;">
            <thead class="text-nowrap">
                <tr>
                    <th class="ps-4 text-center">Order ID</th>
                    <th class="text-center">Date</th>
                    <th class="text-center">Customer</th>
                    <th class="text-center">Items</th>
                    <th class="text-center">Total Amount</th>
                    <th class="text-center">Status</th>
                    <th class="pe-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody id="auto-update-tbody">
                
                @forelse($orders as $order)
                @php
                    $initial = '';
                    if ($order->customer && $order->customer->name) {
                        $words = explode(' ', $order->customer->name);
                        $initial = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    } else {
                        $initial = '??';
                    }
                    
                    $roleTypes = ['personal' => 'primary', 'business' => 'info'];
                    $bg = isset($order->customer) ? ($roleTypes[$order->customer->type] ?? 'primary') : 'secondary';
                    
                    $itemCount = $order->orderItems->sum('quantity');

                    $st = strtolower($order->status ?? '');
                    $badgeColorStatus = match($st) {
                        'pending'    => 'warning',
                        'processing' => 'info',
                        'shipped'    => 'primary',
                        'delivered'  => 'success',
                        'cancelled'  => 'danger',
                        default      => 'secondary'
                    };
                    $badgeLabelStatus = ucfirst($order->status ?? '-');
                @endphp
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td class="ps-4 py-3 text-center">
                        <span class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $order->order_id }}</span>
                    </td>
                    <td class="py-3 text-center">
                        <span class="text-muted" style="font-size: 0.85rem;">{{ $order->created_at->format('d M Y') }}</span>
                    </td>
                    <td class="py-3">
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="rounded-circle bg-{{ $bg }}-subtle text-{{ $bg }} d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 35px; height: 35px; font-size: 0.75rem;">{{ strtoupper($initial) }}</div>
                            <div class="lh-1 text-center">
                                <span class="fw-bold text-dark d-block" style="font-size: 0.85rem;">{{ $order->customer->name ?? '-' }}</span>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $order->customer ? ucfirst($order->customer->type) : 'Unknown' }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 text-center">
                        <span class="text-dark fw-bold" style="font-size: 0.85rem;">{{ $itemCount }}</span> <span class="text-muted small">Items</span>
                    </td>
                    <td class="py-3 text-center">
                        <span class="fw-bold text-dark" style="font-size: 0.9rem;">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </td>
                    <td class="py-3 text-center">
                        @php
                            $displayLabel = $badgeLabelStatus;
                        @endphp
                        <span class="badge bg-{{ $badgeColorStatus }}-subtle text-{{ $badgeColorStatus }} px-2 py-1 rounded-2" style="font-size: 0.75rem;">{{ $displayLabel }}</span>
                    </td>
                    <td class="pe-4 py-3 text-center">
                        <a href="{{ route('sales.orders.detail', $order->order_id) }}" class="btn btn-link p-0 text-muted action-icon">
                            <i class="bi bi-eye fs-5"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No orders found.</td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="p-4 border-top d-flex justify-content-between align-items-center">
        <small class="text-muted" style="font-size: 0.8rem;">Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} entries</small>
        
        <div>
            {{ $orders->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<style>
    .action-icon { display: inline-block; transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .action-icon:hover { transform: scale(1.2); color: #0d6efd !important; }
    
    .bg-success-subtle { background-color: #dcfce7 !important; color: #166534 !important; }
    .bg-warning-subtle { background-color: #fef9c3 !important; color: #854d0e !important; }
    .bg-info-subtle { background-color: #cffafe !important; color: #155e75 !important; }
    .bg-danger-subtle { background-color: #fee2e2 !important; color: #991b1b !important; }
    .bg-primary-subtle { background-color: #dbeafe !important; color: #1e40af !important; }
</style>

@endsection

@section('scripts')
<script>
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh(['#auto-update-tbody'], 15000);
    }
</script>
@endsection