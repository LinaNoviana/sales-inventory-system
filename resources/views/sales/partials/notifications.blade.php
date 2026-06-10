<div class="notification-btn p-2 position-relative" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
    <i class="bi bi-bell fs-5"></i>
    @if($salesNotifs->count() > 0)
        <span class="position-absolute p-1 bg-danger border border-light rounded-circle" style="top: 10px; right: 10px;">
            <span class="visually-hidden">New alerts</span>
        </span>
    @endif
</div>

<ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-0 notification-dropdown-menu" style="width: 320px;">
    <li class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">Notifications</h6>
        @if($salesNotifs->count() > 0)
            <form action="{{ route('notifications.mark_read') }}" method="POST" class="m-0">
                @csrf
                <input type="hidden" name="sales_user_id" value="{{ $salesUserId }}">
                <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0 text-primary" style="font-size: 0.75rem;">Mark all as read</button>
            </form>
        @endif
    </li>

    <div style="max-height: 300px; overflow-y: auto;" class="custom-scrollbar">
        @forelse($salesNotifs as $notif)
            <li>
                <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap"
                   href="{{ route('sales.orders.history') }}">
                    <div class="notification-icon {{ $notif->notification_type === 'order_approved' ? 'bg-success-subtle text-success border-success-subtle' : 'bg-danger-subtle text-danger border-danger-subtle' }} rounded-circle p-2 d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; flex-shrink: 0;">
                        <i class="bi {{ $notif->notification_type === 'order_approved' ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} fs-5"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                            <span class="fw-bold text-dark small">{{ $notif->notification_type === 'order_approved' ? 'Order Approved' : 'Order Rejected' }}</span>
                            <span class="text-muted" style="font-size: 0.65rem; white-space: nowrap;">{{ $notif->notification_created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-secondary mb-0 small lh-sm">{{ $notif->notification_message }}</p>
                    </div>
                </a>
            </li>
        @empty
            <li class="p-4 text-center">
                <i class="bi bi-bell-slash fs-3 text-muted mb-2 d-block"></i>
                <p class="text-muted small mb-0">No new notifications</p>
            </li>
        @endforelse
    </div>

    <li class="p-2 text-center bg-light border-top">
        <a href="{{ route('sales.orders.history') }}" class="small text-decoration-none fw-bold text-primary d-block py-1">View My Order History</a>
    </li>
</ul>
