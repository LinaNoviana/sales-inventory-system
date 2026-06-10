<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Archipelago</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Beans.png') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Fix Tailwind conflict with Bootstrap collapse */
        .collapse.show { visibility: visible !important; }
    </style>
</head>
<body class="admin-body">

    <div id="wrapper">
        
        <aside class="admin-sidebar" id="sidebar-wrapper">
            
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="logo-area">
                    <img src="{{ asset('img/logo-white.png') }}" alt="Logo" width="40" style="filter: invert(1);">
                    <div class="logo-text">
                        <div class="logo-title">ARCHIPELAGO</div>
                        <div class="logo-subtitle">JAYA NUSANTARA</div>
                    </div>
                </a>
                <i class="bi bi-text-indent-right" id="sidebar-toggle" style="cursor: pointer;" title="Close Sidebar"></i>
            </div>

            <div class="sidebar-content">
                
                <div class="menu-label">MAIN HOME</div>
                
                <a href="{{ route('admin.dashboard') }}" class="menu-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-grid-fill bi-main"></i> 
                        <span>Dashboard</span>
                    </div>
                </a>

                <div class="menu-label mt-4">OPERATIONS</div>
                
                @php $isEcommerce = Request::is('admin/products*'); @endphp
                <a href="#ecommerceMenu" data-bs-toggle="collapse" 
                   class="menu-item {{ $isEcommerce ? 'active-parent' : 'collapsed' }}" 
                   aria-expanded="{{ $isEcommerce ? 'true' : 'false' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-bag-fill bi-main"></i> 
                        <span>Ecommerce</span>
                    </div>
                    <i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="collapse submenu {{ $isEcommerce ? 'show' : '' }}" id="ecommerceMenu">
                    <li><a href="{{ route('admin.products.create') }}" class="menu-item {{ Request::routeIs('admin.products.create') ? 'active-sub' : '' }}"><i class="bi bi-plus-lg"></i> Add Product</a></li>
                    <li><a href="{{ route('admin.products.index') }}" class="menu-item {{ Request::routeIs('admin.products.index') ? 'active-sub' : '' }}"><i class="bi bi-list-ul"></i> Product List</a></li>
                    <li><a href="{{ route('admin.products.stock') }}" class="menu-item {{ Request::routeIs('admin.products.stock') ? 'active-sub' : '' }}"><i class="bi bi-boxes"></i> Stock Management</a></li>
                </ul>

                @php $isOrders = Request::is('admin/orders*'); @endphp
                <a href="#orderMenu" data-bs-toggle="collapse" 
                   class="menu-item {{ $isOrders ? 'active-parent' : 'collapsed' }}"
                   aria-expanded="{{ $isOrders ? 'true' : 'false' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-cart-fill bi-main"></i> 
                        <span>Orders</span>
                    </div>
                    <i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="collapse submenu {{ $isOrders ? 'show' : '' }}" id="orderMenu">
                    <li><a href="{{ route('admin.orders.create') }}" class="menu-item {{ Request::routeIs('admin.orders.create') ? 'active-sub' : '' }}"><i class="bi bi-pencil-square"></i> Input Order</a></li>
                    <li><a href="{{ route('admin.orders.index') }}" class="menu-item {{ Request::routeIs('admin.orders.index') ? 'active-sub' : '' }}"><i class="bi bi-receipt"></i> Order List</a></li>
                    <li><a href="{{ route('admin.orders.payment') }}" class="menu-item {{ Request::routeIs('admin.orders.payment') ? 'active-sub' : '' }}"><i class="bi bi-wallet2"></i> Order Payment</a></li>
                </ul>

                @php $isUsers = Request::is('admin/users*'); @endphp
                <a href="#userMenu" data-bs-toggle="collapse" 
                   class="menu-item {{ $isUsers ? 'active-parent' : 'collapsed' }}"
                   aria-expanded="{{ $isUsers ? 'true' : 'false' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-people-fill bi-main"></i> 
                        <span>Users</span>
                    </div>
                    <i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="collapse submenu {{ $isUsers ? 'show' : '' }}" id="userMenu">
                    <li><a href="{{ route('admin.users.index') }}" class="menu-item {{ Request::routeIs('admin.users.index') ? 'active-sub' : '' }}"><i class="bi bi-person-lines-fill"></i> All Users</a></li>
                    <li><a href="{{ route('admin.users.requests') }}" class="menu-item {{ Request::routeIs('admin.users.requests') ? 'active-sub' : '' }}"><i class="bi bi-person-plus-fill"></i> New Request</a></li>
                </ul>

                <a href="{{ route('admin.report.index') }}" class="menu-item {{ Request::routeIs('admin.report.index') ? 'active' : '' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-bar-chart-fill bi-main"></i> 
                        <span>Report & Analytics</span>
                    </div>
                </a>

                <div class="menu-label mt-4">SYSTEM</div>

                <a href="{{ route('admin.activity-logs.index') }}" class="menu-item {{ Request::routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock-history bi-main"></i> 
                        <span>Activity Log</span>
                    </div>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="menu-item {{ Request::routeIs('admin.settings.index') ? 'active' : '' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-gear-fill bi-main"></i> 
                        <span>Tax Settings</span>
                    </div>
                </a>

                <a href="{{ route('logout') }}" 
                   class="menu-item text-danger mt-4"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-box-arrow-right bi-main text-danger"></i> 
                        <span>Logout</span>
                    </div>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </aside>

        <main id="page-content-wrapper">
            
            <nav class="top-navbar d-flex align-items-center px-4 py-3 bg-white border-bottom">
                
                <button id="navbarToggle">
                    <i class="bi bi-list"></i>
                </button>

                <!-- Search Bar Removed per request -->

                <div class="header-actions d-flex align-items-center ms-auto">
                    
                    <div class="dropdown me-3">
                        @php
                            $adminId = session('employee_id');
                            $currentAdmin = $adminId ? \App\Models\Employee::where('employee_id', $adminId)->first() : \App\Models\Employee::where('employee_role', 'admin')->first();
                            $pendingSalesNotifs = $currentAdmin
                                ? \App\Models\Notification::where('employee_id', $currentAdmin->employee_id)->whereNull('notification_read_at')->where('notification_type', 'new_sales_order')->with('order')->latest()->get()
                                : collect();

                            $pendingBusinessUsers = \App\Models\Customer::where('customer_type', 'business')
                                                        ->where('customer_status', 'pending')
                                                        ->orderBy('customer_created_at', 'desc')
                                                        ->get();

                            $showBusinessNego = \App\Models\Notification::whereNull('notification_read_at')
                                ->whereIn('notification_type', ['biz_nego_email', 'pers_chk_email'])
                                ->with('customer')
                                ->latest()
                                ->get();

                            \App\Models\Notification::syncStockNotifications();

                            $lowStockProducts = \App\Models\Notification::whereNull('notification_read_at')
                                ->where('notification_type', 'low_stock')
                                ->get();

                            $expiringSoonBatches = \App\Models\Notification::whereNull('notification_read_at')
                                ->where('notification_type', 'upcoming_expiry')
                                ->get();

                            $criticalBatches = \App\Models\Notification::whereNull('notification_read_at')
                                ->where('notification_type', 'critical_expiry')
                                ->get();

                            $autoZeroBatches = \App\Models\Notification::whereNull('notification_read_at')
                                ->where('notification_type', 'stock_auto_zero')
                                ->get();

                            $productAlertDismissedDate = session('product_alert_dismissed_date');
                            $productAlertsDismissedToday = ($productAlertDismissedDate === now()->toDateString());

                            $showLowStock = $productAlertsDismissedToday ? collect() : $lowStockProducts;
                            $showExpiring = $productAlertsDismissedToday ? collect() : $expiringSoonBatches;
                            $showCritical = $productAlertsDismissedToday ? collect() : $criticalBatches;
                            $showAutoZero = $productAlertsDismissedToday ? collect() : $autoZeroBatches;
                        @endphp
                        <div id="admin-notifications-container">
                            @include('admin.partials.notifications')
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 ps-3 border-start" data-bs-toggle="modal" data-bs-target="#adminProfileModal" style="cursor: pointer;" title="Edit Profile">
                        @php
                            $adminId = session('employee_id');
                            $adminUser = null;
                            if ($adminId) {
                                $adminUser = \App\Models\Employee::where('employee_id', $adminId)->first();
                            }
                            if (!$adminUser) {
                                $adminUser = \App\Models\Employee::where('employee_role', 'admin')->first();
                            }
                            
                            $adminName = $adminUser ? $adminUser->name : 'Lina Noviana';
                            $adminEmail = $adminUser ? $adminUser->email : 'lnoviana4114@gmail.com';
                            $adminPhone = ($adminUser && $adminUser->employee_phone) ? $adminUser->employee_phone : '08517516114';
                            
                            if ($adminUser && $adminUser->employee_photo) {
                                $adminPhoto = asset($adminUser->employee_photo);
                            } else {
                                $adminPhoto = "https://ui-avatars.com/api/?name=".urlencode($adminName)."&background=ffa40a&color=2a1d11&rounded=true";
                            }
                        @endphp
                        <img src="{{ $adminPhoto }}" 
                             class="rounded-circle" 
                             width="40" 
                             height="40" 
                             style="object-fit: cover; width: 40px; height: 40px;"
                             alt="Profile">
                        <div class="d-none d-lg-block">
                            <span class="d-block fw-bold text-dark small">{{ $adminName }}</span>
                            <span class="d-block text-muted" style="font-size: 0.75rem;">Admin</span>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="content-area p-4">
                @if(session('success_profile'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 mb-4 border-0 bg-success-subtle text-success fw-bold" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>{{ session('success_profile') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error_profile'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center rounded-3 mb-4 border-0 text-danger fw-bold" role="alert">
                        <i class="bi bi-x-circle-fill me-2 fs-5"></i>
                        <div>{{ session('error_profile') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>

        </main>
    </div>

    <!-- Admin Profile Modal -->
    <div class="modal fade" id="adminProfileModal" tabindex="-1" aria-labelledby="adminProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="adminProfileModalLabel">Admin Profile Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4 text-center">
                            <img src="{{ $adminPhoto ?? 'https://ui-avatars.com/api/?name=Lina+Noviana&background=ffa40a&color=2a1d11&rounded=true' }}" id="adminProfilePreview" class="rounded-circle mb-3 mx-auto" width="90" height="90" style="object-fit: cover; width: 90px; height: 90px; border: 3px solid #f4f6f8;" alt="Profile">
                            <div>
                                <label class="btn btn-sm btn-light fw-bold px-3 rounded-pill" style="cursor: pointer;">
                                    <i class="bi bi-camera me-1"></i> Change Photo
                                    <input type="file" name="employee_photo" class="d-none" accept="image/*" onchange="previewAdminPhoto(event)">
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" class="form-control bg-light fw-bold text-muted" value="{{ $adminName ?? 'Lina Noviana' }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control fw-bold" value="{{ old('email', $adminEmail ?? 'lnoviana4114@gmail.com') }}" required placeholder="e.g. lnoviana4114@gmail.com">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Phone Number</label>
                            <input type="text" name="employee_phone" class="form-control fw-bold" value="{{ old('employee_phone', $adminPhone ?? '08517516114') }}" placeholder="e.g. 08517516114">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2 fw-bold" style="border-radius: 10px;">
                                <i class="bi bi-save me-2"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const wrapper = document.getElementById('wrapper');
            const sidebarToggle = document.getElementById('sidebar-toggle'); 
            const navbarToggle = document.getElementById('navbarToggle');   

            function toggleSidebar() {
                wrapper.classList.toggle('toggled');
            }

            if(sidebarToggle) sidebarToggle.addEventListener('click', toggleSidebar);
            if(navbarToggle) navbarToggle.addEventListener('click', toggleSidebar);
        });

        function previewAdminPhoto(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('adminProfilePreview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <script>
        // Admin Real-time Notifications Polling
        function fetchAdminNotifications() {
            fetch('{{ route("admin.api.notifications") }}')
                .then(response => response.json())
                .then(data => {
                    // Update Badge
                    const bellIconContainer = document.querySelector('.notification-btn');
                    if(bellIconContainer) {
                        let badge = bellIconContainer.querySelector('.bg-danger.rounded-circle');
                        
                        if (data.unread_count > 0) {
                            if (!badge) {
                                bellIconContainer.insertAdjacentHTML('beforeend', '<span class="position-absolute p-1 bg-danger border border-light rounded-circle" style="top: 10px; right: 10px;"><span class="visually-hidden">New alerts</span></span>');
                            }
                        } else {
                            if (badge) badge.remove();
                        }
                    }

                    // Update Dropdown HTML
                    const dropdownContainer = document.getElementById('admin-notifications-container');
                    if (dropdownContainer && data.html) {
                        if (!dropdownContainer.querySelector('.show')) {
                            dropdownContainer.innerHTML = data.html;
                        }
                    }
                })
                .catch(error => console.error('Error fetching notifications:', error));
        }

        // Poll every 15 seconds
        setInterval(fetchAdminNotifications, 15000);
    </script>
    
    <!-- Auto Refresh Real-Time PJAX Script -->
    <script src="{{ asset('js/auto-refresh.js') }}"></script>
    
    <!-- SweetAlert2 for Success Messages -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2500,
                position: 'center'
            });
        });
    </script>
    @endif

    @yield('scripts')
</body>
</html>