<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Portal - Archipelago</title>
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
                <a href="{{ route('sales.dashboard') }}" class="logo-area">
                    <img src="{{ asset('img/logo-white.png') }}" alt="Logo" width="40" style="filter: invert(1);">
                    <div class="logo-text">
                        <div class="logo-title">ARCHIPELAGO</div>
                        <div class="logo-subtitle">JAYA NUSANTARA</div>
                    </div>
                </a>
                <i class="bi bi-text-indent-right" id="sidebar-toggle" style="cursor: pointer;" title="Close Sidebar"></i>
            </div>

            <div class="sidebar-content">
                
                <div class="menu-label">OVERVIEW</div>
                
                <a href="{{ route('sales.dashboard') }}" class="menu-item {{ Request::routeIs('sales.dashboard') ? 'active' : '' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-grid-fill bi-main"></i> 
                        <span>My Dashboard</span>
                    </div>
                </a>

                <div class="menu-label mt-4">SALES ACTIVITIES</div>
                
                @php $isOrders = Request::is('sales/orders*'); @endphp
                <a href="#salesOrderMenu" data-bs-toggle="collapse" 
                   class="menu-item {{ $isOrders ? 'active-parent' : 'collapsed' }}"
                   aria-expanded="{{ $isOrders ? 'true' : 'false' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-cart-fill bi-main"></i> 
                        <span>Orders</span>
                    </div>
                    <i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="collapse submenu {{ $isOrders ? 'show' : '' }}" id="salesOrderMenu">
                    <li>
                        <a href="{{ route('sales.orders.create') }}" class="menu-item {{ Request::routeIs('sales.orders.create') ? 'active-sub' : '' }}">
                            <i class="bi bi-pencil-square"></i> Input Order
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('sales.orders.history') }}" class="menu-item {{ Request::routeIs('sales.orders.history') ? 'active-sub' : '' }}">
                            <i class="bi bi-clock-history"></i> My Order History
                        </a>
                    </li>
                </ul>

                @php $isCustomers = Request::is('sales/customers*'); @endphp
                <a href="#customerMenu" data-bs-toggle="collapse" 
                class="menu-item {{ $isCustomers ? 'active-parent' : 'collapsed' }}"
                aria-expanded="{{ $isCustomers ? 'true' : 'false' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-rolodex bi-main"></i> 
                        <span>My Customers</span>
                    </div>
                    <i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="collapse submenu {{ $isCustomers ? 'show' : '' }}" id="customerMenu">
                    <li>
                        <a href="{{ route('sales.customers.create') }}" class="menu-item {{ Request::routeIs('sales.customers.create') ? 'active-sub' : '' }}">
                            <i class="bi bi-person-plus"></i> Add New Customer
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('sales.customers.index') }}" class="menu-item {{ Request::routeIs('sales.customers.index') ? 'active-sub' : '' }}">
                            <i class="bi bi-person-lines-fill"></i> Customer List
                        </a>
                    </li>
                </ul>

                <div class="menu-label mt-4">RESOURCES</div>

                <a href="{{ route('sales.catalog.index') }}" class="menu-item {{ Request::routeIs('sales.catalog.index') ? 'active' : '' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-grid-fill bi-main"></i> 
                        <span>Product Catalog</span>
                    </div>
                </a>

                <a href="{{ route('sales.stock.index') }}" class="menu-item {{ Request::routeIs('sales.stock.index') ? 'active' : '' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-box-seam-fill bi-main"></i> 
                        <span>Check Stock</span>
                    </div>
                </a>

                <div class="menu-label mt-4">SYSTEM</div>

                <a href="{{ route('sales.activity-logs.index') }}" class="menu-item {{ Request::routeIs('sales.activity-logs.*') ? 'active' : '' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock-history bi-main"></i> 
                        <span>Activity Log</span>
                    </div>
                </a>

                <a href="{{ route('logout') }}" 
                   class="menu-item text-danger mt-5" 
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




                <div class="header-actions d-flex align-items-center ms-auto">
                    
                    <div class="dropdown me-3">
                        @php
                            $salesUserId = session('employee_id');
                            // Fallback jika session sales_id belum ada
                            if (!$salesUserId && session('role') === 'sales') {
                                $fallbackSales = \App\Models\Employee::where('employee_role', 'sales')->first();
                                $salesUserId = $fallbackSales?->employee_id;
                                if ($salesUserId) session(['employee_id' => $salesUserId]);
                            }
                            // Hanya notifikasi yang belum dibaca
                            $salesNotifs = $salesUserId
                                ? \App\Models\Notification::where('employee_id', $salesUserId)
                                    ->whereIn('notification_type', ['order_approved', 'order_rejected'])
                                    ->whereNull('notification_read_at')
                                    ->with('order')
                                    ->latest()
                                    ->get()
                                : collect();
                        @endphp
                        <div id="sales-notifications-container">
                            @include('sales.partials.notifications')
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 ps-3 border-start" data-bs-toggle="modal" data-bs-target="#salesProfileModal" style="cursor: pointer;" title="Edit Profile">
                        @php
                            $salesUser = \App\Models\Employee::find(session('employee_id')) ?? \App\Models\Employee::where('employee_role', 'sales')->first();
                            
                            $salesName = $salesUser ? $salesUser->name : 'Robin Viery';
                            $salesEmail = $salesUser ? $salesUser->email : 's31220021@student.ubm.ac.id';
                            $salesPhone = ($salesUser && $salesUser->employee_phone) ? $salesUser->employee_phone : '085183134117';
                            
                            if ($salesUser && $salesUser->employee_photo) {
                                $salesPhoto = asset($salesUser->employee_photo);
                            } else {
                                $salesPhoto = "https://ui-avatars.com/api/?name=".urlencode($salesName)."&background=primary&color=fff&rounded=true";
                            }
                        @endphp
                        <img src="{{ $salesPhoto }}" 
                             class="rounded-circle border" 
                             width="40" 
                             height="40" 
                             style="object-fit: cover; width: 40px; height: 40px;"
                             alt="Profile">
                        <div class="d-none d-lg-block lh-1 text-start ms-2">
                            <span class="d-block fw-bold text-dark" style="font-size: 0.9rem;">{{ $salesName }}</span>
                            <span class="d-block text-muted mt-1" style="font-size: 0.75rem;">Sales</span>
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
    
    <!-- Sales Profile Modal -->
    <div class="modal fade" id="salesProfileModal" tabindex="-1" aria-labelledby="salesProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="salesProfileModalLabel">Sales Profile Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('sales.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4 text-center">
                            <img src="{{ $salesPhoto ?? 'https://ui-avatars.com/api/?name=Robin+Viery&background=primary&color=fff&rounded=true' }}" id="salesProfilePreview" class="rounded-circle mb-3 mx-auto" width="90" height="90" style="object-fit: cover; width: 90px; height: 90px; border: 3px solid #f4f6f8;" alt="Profile">
                            <div>
                                <label class="btn btn-sm btn-light fw-bold px-3 rounded-pill" style="cursor: pointer;">
                                    <i class="bi bi-camera me-1"></i> Change Photo
                                    <input type="file" name="employee_photo" class="d-none" accept="image/*" onchange="previewSalesPhoto(event)">
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" class="form-control bg-light fw-bold text-muted" value="{{ $salesName ?? 'Robin Viery' }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control fw-bold" value="{{ old('email', $salesEmail ?? 's31220021@student.ubm.ac.id') }}" required placeholder="e.g. s31220021@student.ubm.ac.id">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Phone Number</label>
                            <input type="text" name="employee_phone" class="form-control fw-bold" value="{{ old('employee_phone', $salesPhone ?? '085183134117') }}" placeholder="e.g. 085183134117">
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
        
        function previewSalesPhoto(event) {
            const input = event.target;
            const reader = new FileReader();
            reader.onload = function() {
                const dataURL = reader.result;
                const img = document.getElementById('salesProfilePreview');
                img.src = dataURL;
            };
            if(input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    
    <script>
        // Sales Real-time Notifications Polling
        function fetchSalesNotifications() {
            fetch('{{ route("sales.api.notifications.sales") }}')
                .then(response => response.json())
                .then(data => {
                    // Update Badge
                    const bellIconContainer = document.querySelector('.notification-btn');
                    if (bellIconContainer) {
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
                    const dropdownContainer = document.getElementById('sales-notifications-container');
                    if (dropdownContainer && data.html) {
                        if (!dropdownContainer.querySelector('.show')) {
                            dropdownContainer.innerHTML = data.html;
                        }
                    }
                })
                .catch(error => console.error('Error fetching sales notifications:', error));
        }

        // Poll every 15 seconds
        setInterval(fetchSalesNotifications, 15000);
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