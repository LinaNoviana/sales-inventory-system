@php
    $totalBell = ($pendingBusinessUsers ? $pendingBusinessUsers->count() : 0)
        + $pendingSalesNotifs->count()
        + $showLowStock->count()
        + $showExpiring->count()
        + $showCritical->count()
        + $showAutoZero->count()
        + ($showBusinessNego ?? collect())->count();
@endphp
<div class="notification-btn p-2 position-relative" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
    <i class="bi bi-bell fs-5"></i>
    @if($totalBell > 0)
        <span class="position-absolute p-1 bg-danger border border-light rounded-circle" style="top: 10px; right: 10px;">
            <span class="visually-hidden">New alerts</span>
        </span>
    @endif
</div>

<ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-0 notification-dropdown-menu" style="width: 340px;">
    <li class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">Notifications</h6>
        @if($totalBell > 0)
            <form action="{{ route('notifications.mark_read') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0 text-primary" style="font-size: 0.75rem;">Mark all as read</button>
            </form>
        @endif
    </li>
    
    <div style="max-height: 300px; overflow-y: auto;" class="custom-scrollbar">
        {{-- Business Nego & Personal Checkout Email Notifications --}}
        @foreach($showBusinessNego ?? collect() as $negoNotif)
            <li>
                @if($negoNotif->notification_type === 'pers_chk_email')
                    <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap" href="{{ route('admin.orders.index') }}">
                        <div class="notification-icon rounded-circle p-2 d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; flex-shrink: 0; background: #e6ffed; color: #28a745; border-color: #a3cfbb !important;">
                            <i class="bi bi-envelope-open fs-5"></i>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                                <span class="fw-bold text-dark small">New Order via Email</span>
                                <span class="text-muted" style="font-size: 0.65rem; white-space: nowrap;">{{ $negoNotif->notification_created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-secondary mb-0 small lh-sm">{{ $negoNotif->notification_message }}</p>
                        </div>
                    </a>
                @else
                    <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap" href="{{ route('admin.users.index') }}">
                        <div class="notification-icon rounded-circle p-2 d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; flex-shrink: 0; background: #e8f4fd; color: #0d6efd; border-color: #9ec5fe !important;">
                            <i class="bi bi-envelope-check fs-5"></i>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                                <span class="fw-bold text-dark small">Business Nego via Email</span>
                                <span class="text-muted" style="font-size: 0.65rem; white-space: nowrap;">{{ $negoNotif->notification_created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-secondary mb-0 small lh-sm">{{ $negoNotif->notification_message }}</p>
                        </div>
                    </a>
                @endif
            </li>
        @endforeach

        {{-- Pending Sales Approvals --}}
        @foreach($pendingSalesNotifs as $notif)
            <li>
                <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap" href="{{ route('admin.orders.index') }}">
                    <div class="notification-icon bg-warning-subtle text-warning rounded-circle p-2 d-flex align-items-center justify-content-center border border-warning-subtle" style="width: 40px; height: 40px; flex-shrink: 0;">
                        <i class="bi bi-cart-check fs-5"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                            <span class="fw-bold text-dark small">New Sales Order</span>
                            <span class="text-muted" style="font-size: 0.65rem; white-space: nowrap;">{{ $notif->notification_created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-secondary mb-0 small lh-sm">{{ $notif->notification_message }}</p>
                    </div>
                </a>
            </li>
        @endforeach

        {{-- Pending Business Account Requests --}}
        @if(isset($pendingBusinessUsers) && $pendingBusinessUsers->count() > 0)
            @foreach($pendingBusinessUsers as $pendingUser)
                <li>
                    <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap" href="{{ route('admin.users.requests') }}">
                        <div class="notification-icon bg-light text-primary rounded-circle p-2 d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; flex-shrink: 0;">
                            <i class="bi bi-building-add fs-5"></i>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                                <span class="fw-bold text-dark small">New Business Request</span>
                                <span class="text-muted" style="font-size: 0.65rem; white-space: nowrap;">{{ $pendingUser->created_at ? $pendingUser->created_at->diffForHumans() : '' }}</span>
                            </div>
                            <p class="text-secondary mb-0 small lh-sm">
                                <span class="fw-semibold text-dark">{{ $pendingUser->business_name }}</span> has registered and needs approval.
                            </p>
                        </div>
                    </a>
            </li>
            @endforeach
        @endif

        {{-- Auto-Zero Alerts (0-15 Days) --}}
        @foreach($showAutoZero as $azBatch)
            <li>
                <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap" href="{{ route('admin.products.stock') }}">
                    <div class="notification-icon bg-dark text-white rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; flex-shrink: 0;">
                        <i class="bi bi-shield-x fs-5"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                            <span class="fw-bold text-dark small">Stock Auto-Zero</span>
                            @php
                                $daysLeft = $azBatch->getDaysToExpiry();
                            @endphp
                            <span class="text-danger fw-bold" style="font-size: 0.65rem;">
                                @if($daysLeft !== null)
                                    {{ $daysLeft > 0 ? "$daysLeft days left" : ($daysLeft === 0 ? "Expires today" : "Expired " . abs($daysLeft) . " days ago") }}
                                @else
                                    {{ $azBatch->notification_created_at->diffForHumans() }}
                                @endif
                            </span>
                        </div>
                        <p class="text-secondary mb-0 small lh-sm">
                            {{ $azBatch->notification_message }}
                        </p>
                    </div>
                </a>
            </li>
        @endforeach

        {{-- Critical Expiry Alerts (16-30 Days) --}}
        @foreach($showCritical as $critBatch)
            <li>
                <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap" href="{{ route('admin.products.stock') }}">
                    <div class="notification-icon bg-danger text-white rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; flex-shrink: 0;">
                        <i class="bi bi-exclamation-triangle fs-5"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                            <span class="fw-bold text-dark small">Critical Expiry</span>
                            @php
                                $daysLeft = $critBatch->getDaysToExpiry();
                            @endphp
                            <span class="text-danger fw-bold" style="font-size: 0.65rem;">
                                @if($daysLeft !== null)
                                    {{ $daysLeft > 0 ? "$daysLeft days left" : ($daysLeft === 0 ? "Expires today" : "Expired " . abs($daysLeft) . " days ago") }}
                                @else
                                    {{ $critBatch->notification_created_at->diffForHumans() }}
                                @endif
                            </span>
                        </div>
                        <p class="text-secondary mb-0 small lh-sm">
                            {{ $critBatch->notification_message }}
                        </p>
                    </div>
                </a>
            </li>
        @endforeach

        {{-- Low Stock Alerts --}}
        @foreach($showLowStock as $lowProd)
            <li>
                <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap" href="{{ route('admin.products.show', $lowProd->product_id) }}">
                    <div class="notification-icon rounded-circle p-2 d-flex align-items-center justify-content-center border" style="width:40px;height:40px;flex-shrink:0;background:#fff3cd;color:#856404;border-color:#ffc107 !important;">
                        <i class="bi bi-box-seam fs-5"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                            <span class="fw-bold text-dark small">Low Stock</span>
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill" style="font-size:0.6rem;">{{ $lowProd->notification_created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-secondary mb-0 small lh-sm">
                            {{ $lowProd->notification_message }}
                        </p>
                    </div>
                </a>
            </li>
        @endforeach

        {{-- Expiring Soon Alerts (31-75 Days) --}}
        @foreach($showExpiring as $expBatch)
            <li>
                <a class="dropdown-item p-3 notification-item unread d-flex gap-3 align-items-start text-wrap" href="{{ route('admin.products.show', $expBatch->product_id) }}">
                    <div class="notification-icon rounded-circle p-2 d-flex align-items-center justify-content-center border" style="width:40px;height:40px;flex-shrink:0;background:#f8d7da;color:#842029;border-color:#f5c2c7 !important;">
                        <i class="bi bi-calendar-x fs-5"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center mb-1 w-100">
                            <span class="fw-bold text-dark small">Upcoming Expiry</span>
                            @php
                                $daysLeft = $expBatch->getDaysToExpiry();
                            @endphp
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill" style="font-size:0.6rem;">
                                @if($daysLeft !== null)
                                    {{ $daysLeft > 0 ? "$daysLeft days left" : ($daysLeft === 0 ? "Expires today" : "Expired " . abs($daysLeft) . " days ago") }}
                                @else
                                    {{ $expBatch->notification_created_at->diffForHumans() }}
                                @endif
                            </span>
                        </div>
                        <p class="text-secondary mb-0 small lh-sm">
                            {{ $expBatch->notification_message }}
                        </p>
                    </div>
                </a>
            </li>
        @endforeach

        @if($totalBell === 0)
            <li class="p-4 text-center">
                <i class="bi bi-bell-slash fs-3 text-muted mb-2 d-block"></i>
                <p class="text-muted small mb-0">No new notifications</p>
            </li>
        @endif
    </div>
    
    <li class="p-2 text-center bg-light border-top">
        <a href="{{ route('admin.orders.index') }}" class="small text-decoration-none fw-bold text-primary d-block py-1">View All Orders</a>
    </li>
</ul>
</ul>

