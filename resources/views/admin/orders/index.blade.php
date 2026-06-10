@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">Order List</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="/admin" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-muted text-decoration-none">Orders</a></li>
            <li class="breadcrumb-item active" aria-current="page">Order List</li>
        </ol>
    </nav>
</div>
@if(isset($pendingCount) && $pendingCount > 0)
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4" style="border-radius: 12px; background: #fffbeb; border-left: 5px solid #f59e0b !important;">
        <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
            <i class="bi bi-exclamation-triangle-fill text-white small"></i>
        </div>
        <div class="flex-grow-1">
            <span class="fw-bold text-warning-emphasis">Unprocessed Orders!</span>
            <span class="text-muted ms-1 small">There are <strong>{{ $pendingCount }}</strong> orders currently in "Pending" status that need your attention.</span>
        </div>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-warning btn-sm fw-bold rounded-pill px-3 ms-3 shadow-sm" style="font-size: 0.75rem;">
            View Pending
        </a>
    </div>
@endif

<div class="card-white p-0">
    
    <div class="p-4 border-bottom border-light">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
            <div class="table-search-bar">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Order ID..." style="width: 250px;">
            </div>

            <select name="source" class="form-select border-0 bg-light text-black" style="width: 150px; border-radius: 8px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">All Sources</option>
                <option value="WhatsApp" {{ request('source') == 'WhatsApp' ? 'selected' : '' }}>WhatsApp</option>
                <option value="Sales" {{ request('source') == 'Sales' ? 'selected' : '' }}>Sales</option>
            </select>

            <select name="type" class="form-select border-0 bg-light text-black" style="width: 150px; border-radius: 8px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">All Types</option>
                <option value="personal" {{ request('type') == 'personal' ? 'selected' : '' }}>Personal</option>
                <option value="business" {{ request('type') == 'business' ? 'selected' : '' }}>Business</option>
            </select>

            <select name="status" class="form-select border-0 bg-light text-black" style="width: 150px; border-radius: 8px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="order placed" {{ request('status') == 'order placed' ? 'selected' : '' }}>Order Placed</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            @if(request('search') || request('source') || request('type') || request('status'))
                <a href="{{ route('admin.orders.index') }}" class="btn btn-light border-0 bg-light d-flex align-items-center" style="border-radius: 8px; font-size: 0.85rem; color: #dc3545;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-custom-header align-middle mb-0">
            <thead class="text-nowrap text-center align-middle">
                <tr>
                    <th>Order ID / Type</th>
                    <th>Source</th>
                    <th>Qty</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Delivery</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="auto-update-tbody">
                @forelse($orders as $order)
                @php
                    $totalItems = $order->orderItems->count();
                    $isBusinessCustomer = $order->customer ? $order->customer->type === 'business' : false;
                    $statusColors = [
                        'pending' => 'bg-warning-subtle text-warning-emphasis',
                        'order placed' => 'bg-info-subtle text-info-emphasis',
                        'processing' => 'bg-info-subtle text-info-emphasis',
                        'shipped' => 'bg-primary-subtle text-primary',
                        'delivered' => 'bg-success-subtle text-success',
                        'cancelled' => 'bg-danger-subtle text-danger',
                    ];
                    $statusColor = $statusColors[$order->status] ?? 'bg-secondary-subtle text-secondary';
                    
                    $paymentColors = [
                        'unpaid' => 'bg-danger-subtle text-danger',
                        'paid' => 'bg-success-subtle text-success',
                        'canceled' => 'bg-secondary-subtle text-secondary',
                    ];
                    $paymentColor = $paymentColors[$order->payment->payment_status ?? 'unpaid'] ?? 'bg-secondary-subtle text-secondary';
                @endphp
                <tr class="text-center">
                    <td class="text-nowrap">
                        <div class="fw-bold text-dark small">{{ $order->order_id }}</div>
                        @if($isBusinessCustomer)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill" style="font-size: 0.65rem;">
                                <i class="bi bi-briefcase me-1"></i>Business
                            </span>
                        @else
                            <span class="badge bg-light text-secondary border rounded-pill" style="font-size: 0.65rem;">
                                <i class="bi bi-person me-1"></i>Personal
                            </span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        @if(strtolower($order->order_source ?? $order->source ?? '') == 'sales')
                            @php
                                $salesName = '';
                                if ($order->customer && $order->customer->employee_id) {
                                    $salesUser = \App\Models\Employee::find($order->customer->employee_id);
                                    if ($salesUser) {
                                        $salesName = ' - ' . explode(' ', $salesUser->name)[0];
                                    }
                                }
                            @endphp
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill fw-normal px-2">
                                <i class="bi bi-person-badge me-1"></i> Sales{{ $salesName }}
                            </span>
                        @else
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fw-normal px-2">
                                <i class="bi bi-whatsapp me-1"></i> WhatsApp
                            </span>
                        @endif
                    </td>
                    <td class="text-dark small text-center">{{ $totalItems }}</td>
                    <td class="fw-bold text-dark small text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="text-nowrap">
                        @php
                            $statusLabel = ucwords($order->status);
                        @endphp
                        <span class="badge {{ $statusColor }} px-3 py-1 rounded-2">{{ $statusLabel }}</span>
                    </td>

                    {{-- Delivery column --}}
                    <td class="text-nowrap">
                        @if($order->status == 'cancelled' || ($order->payment->payment_status ?? 'unpaid') != 'paid')
                            @php
                                $tipMsg = $order->status == 'cancelled'
                                    ? 'Order has been cancelled.'
                                    : 'Order has not been paid yet. Please complete payment to proceed.';
                            @endphp
                            <span
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                data-bs-container="body"
                                data-bs-custom-class="order-tooltip"
                                title="{{ $tipMsg }}"
                                style="display:inline-block; cursor:not-allowed;"
                            >
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" style="font-size: 0.75rem; pointer-events: none;" disabled>
                                    <i class="bi bi-geo-alt me-1"></i> Delivery
                                </button>
                            </span>
                        @else
                            <a href="{{ route('admin.orders.delivery_edit', $order->order_id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 0.75rem;">
                                <i class="bi bi-geo-alt me-1"></i> Delivery
                            </a>
                        @endif
                    </td>
                    
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn-action-icon text-primary" title="View Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            
                            @if($isBusinessCustomer)
                            <a href="{{ route('admin.orders.edit', $order->order_id) }}" class="btn-action-icon text-muted" title="Edit Order">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endif

                            @php
                                $src = strtolower($order->order_source ?? 'whatsapp');
                                $payStatus = strtolower($order->payment_status ?? $order->payment->payment_status ?? 'unpaid');
                                $showDelete = ($src !== 'sales') && ($payStatus === 'unpaid');
                            @endphp

                            @if($showDelete)
                            <button
                                type="button"
                                class="btn-action-icon text-danger"
                                title="{{ str_starts_with($order->order_id, 'BS') ? 'Cancel Order' : 'Delete Order' }}"
                                onclick="confirmDeleteOrder('{{ $order->order_id }}', '{{ $src }}')"
                            >
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </div>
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

    <div class="p-4 d-flex justify-content-between align-items-center border-top border-light">
        <span class="text-muted small">
            Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} entries
        </span>
        <nav>
            {{ $orders->links('pagination::bootstrap-4') }}
        </nav>
    </div>
</div>

@endsection

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteOrderModal" tabindex="-1" aria-labelledby="deleteOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:rgba(220,53,69,.1);">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                    </div>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="deleteOrderModalLabel">Delete Order</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteOrderForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-body pt-3">
                    <p class="text-muted mb-1" id="deleteModalSubtitle">You are about to permanently delete order</p>
                    <p class="fw-bold text-dark fs-6 mb-3" id="deleteOrderIdDisplay"></p>
                    
                    <div id="cancelReasonContainer" style="display: none;">
                        <label class="form-label small fw-bold text-dark">Cancellation Reason <span class="text-danger">*</span></label>
                        <textarea name="cancel_reason" id="cancelReasonInput" class="form-control mb-3" rows="3" placeholder="e.g. Customer changed their mind, stock error, etc." required></textarea>
                    </div>

                    <div class="alert alert-danger d-flex gap-2 align-items-start py-2 px-3" id="deleteAlertBox" style="font-size:0.82rem;border-radius:8px;">
                        <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
                        <span id="deleteAlertText">This action <strong>cannot be undone</strong>. The order, its items, payment record, tracking history, and notifications will all be permanently removed. Stock will be restored automatically.</span>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold" id="confirmDeleteBtn">
                        <i class="bi bi-trash me-1"></i> Delete Permanently
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<style>
/* Bootstrap custom tooltip theme */
.order-tooltip .tooltip-inner {
    background-color: #1e293b;
    color: #fff;
    font-size: 0.78rem;
    line-height: 1.4;
    max-width: 220px;
    padding: 8px 12px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}
.order-tooltip.bs-tooltip-top .tooltip-arrow::before {
    border-top-color: #1e293b;
}
.order-tooltip.bs-tooltip-bottom .tooltip-arrow::before {
    border-bottom-color: #1e293b;
}
</style>

<script>
    // Robust tooltip initialization with PJAX compatibility
    document.addEventListener('DOMContentLoaded', function () {
        function initTooltips() {
            // Initialize new instances
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                bootstrap.Tooltip.getOrCreateInstance(el, { 
                    trigger: 'hover',
                    container: 'body' 
                });
            });
        }

        // Run initially
        initTooltips();

        // Watch for PJAX DOM replacements on the table body
        const tbody = document.getElementById('auto-update-tbody');
        if (tbody) {
            const observer = new MutationObserver(function(mutations) {
                let hasChildChanges = mutations.some(m => m.type === 'childList');
                if (hasChildChanges) {
                    // Clean up any orphaned Bootstrap tooltip DOM elements left behind by the refresh
                    document.querySelectorAll('.tooltip').forEach(t => t.remove());
                    // Re-initialize on the new elements
                    initTooltips();
                }
            });
            observer.observe(tbody, { childList: true });
        }
    });

    // Initialize smart PJAX auto refresh
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh(['#auto-update-tbody'], 15000);
    }

    // Delete order confirmation modal
    function confirmDeleteOrder(orderId, source) {
        var baseUrl = '{{ url("admin/orders") }}';
        var form = document.getElementById('deleteOrderForm');
        form.action = baseUrl + '/' + orderId;
        
        document.getElementById('deleteOrderIdDisplay').textContent = orderId;
        
        const subtitle = document.getElementById('deleteModalSubtitle');
        const alertText = document.getElementById('deleteAlertText');
        const alertBox = document.getElementById('deleteAlertBox');
        const reasonContainer = document.getElementById('cancelReasonContainer');
        const reasonInput = document.getElementById('cancelReasonInput');
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        const modalTitle = document.getElementById('deleteOrderModalLabel');

        if (source === 'sales' || orderId.startsWith('BS')) {
            modalTitle.innerText = 'Cancel Order';
            subtitle.innerText = 'You are about to cancel order';
            alertText.innerHTML = 'This order will be <strong>cancelled</strong> and kept in history. Stock will be restored automatically.';
            alertBox.classList.replace('alert-danger', 'alert-warning');
            reasonContainer.style.display = 'block';
            reasonInput.setAttribute('required', 'required');
            confirmBtn.innerHTML = '<i class="bi bi-x-circle me-1"></i> Cancel Order';
            confirmBtn.classList.replace('btn-danger', 'btn-warning');
        } else {
            modalTitle.innerText = 'Delete Order';
            subtitle.innerText = 'You are about to permanently delete order';
            alertText.innerHTML = 'This action <strong>cannot be undone</strong>. The order and all related records will be permanently removed. Stock will be restored.';
            alertBox.classList.replace('alert-warning', 'alert-danger');
            reasonContainer.style.display = 'none';
            reasonInput.removeAttribute('required');
            confirmBtn.innerHTML = '<i class="bi bi-trash me-1"></i> Delete Order';
            confirmBtn.classList.replace('btn-warning', 'btn-danger');
        }

        var modal = new bootstrap.Modal(document.getElementById('deleteOrderModal'));
        modal.show();
    }
</script>
@endsection