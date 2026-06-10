@extends('layouts.sales')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">My Customer List</h4>
        <small class="text-muted">Manage your leads and clients data</small>
    </div>
    <a href="{{ route('sales.customers.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-bold d-flex align-items-center gap-2" style="border-radius: 8px;">
        <i class="bi bi-plus-lg"></i> Add New Lead
    </a>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-light border-0 text-dark" placeholder="Search customer name, phone..." style="font-size: 0.9rem; padding: 10px;">
                    </div>
                </div>
                
                <div class="col-lg-3">
                    <select name="type" class="form-select bg-light border-0 text-muted" style="font-size: 0.9rem; padding: 10px;" onchange="this.form.submit()">
                        <option value="All Types" {{ request('type') == 'All Types' ? 'selected' : '' }}>All Types</option>
                        <option value="business" {{ request('type') == 'business' ? 'selected' : '' }}>Business</option>
                        <option value="personal" {{ request('type') == 'personal' ? 'selected' : '' }}>Personal</option>
                    </select>
                </div>
                
                <div class="col-lg-4 text-end">
                    <!-- Cleaned up status and filter icons -->
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table align-middle mb-0" style="width: 100%;">
            <thead class="bg-light">
                    <th class="ps-4 py-3 text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Customer Name</th>
                    <th class="py-3 text-center text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Contact Info</th>
                    <th class="py-3 text-center text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Address</th>
                    <th class="py-3 text-center text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Orders</th>
                    <th class="py-3 text-center text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Total Spend</th>
                    <th class="pe-4 py-3 text-center text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Action</th>
                </tr>
            </thead>
            <tbody>
                
                @if($customers->isEmpty())
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-people fs-2 text-muted mb-3 d-block"></i>
                        <h6 class="text-secondary">No leads or customers found.</h6>
                        <p class="text-muted small">Start adding new leads to build your customer base.</p>
                        <a href="{{ route('sales.customers.create') }}" class="btn btn-outline-primary btn-sm mt-2">Add First Lead</a>
                    </td>
                </tr>
                @else
                    @foreach($customers as $cust)
                    @php
                        // Derive some variables for UI styling based on the record
                        $type = ucfirst($cust->role);
                        $bg = $type === 'Business' ? 'primary' : 'info';
                        $status = ucfirst($cust->status);
                        
                        $color = 'secondary';
                        if (strtolower($status) === 'active') $color = 'success';
                        elseif (strtolower($status) === 'inactive') $color = 'danger';
                        elseif (strtolower($status) === 'created') $color = 'info';
                        
                        // Extract initials
                        $words = preg_split("/\s+/", $cust->name);
                        $initials = "";
                        foreach ($words as $w) {
                            $initials .= mb_substr($w, 0, 1);
                        }
                        $initial = strtoupper(mb_substr($initials, 0, 2));
                        
                        // Aggregate orders and spend (assuming Order model relationship exists)
                        $ordersCount = $cust->orders ? $cust->orders->count() : 0;
                        $totalSpend = $cust->orders ? $cust->orders->filter(fn($o) => optional($o->payment)->payment_status === 'paid')->sum('total') : 0;
                        $formattedSpend = 'Rp ' . number_format($totalSpend, 0, ',', '.');
                        
                        $loc = implode(', ', array_filter([$cust->city, $cust->country]));
                        if (empty($loc)) $loc = '-';
                    @endphp
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-{{ $bg }}-subtle text-{{ $bg }} d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 35px; height: 35px; font-size: 0.75rem;">{{ $initial }}</div>
                                <div class="lh-1">
                                    <span class="fw-bold text-dark d-block" style="font-size: 0.85rem;">{{ $cust->name }}</span>
                                    <small class="text-muted" style="font-size: 0.7rem;">{{ $type }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <span class="text-dark d-block" style="font-size: 0.85rem;">{{ $cust->phone }}</span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="text-dark fw-bold" style="font-size: 0.85rem;">{{ $loc }}</span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge bg-light text-secondary border fw-normal px-2">{{ $ordersCount }} Orders</span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $formattedSpend }}</span>
                        </td>
                        <td class="pe-4 py-3 text-center">
                            <button type="button" class="btn btn-link p-0 text-muted action-icon" 
                                    onclick="showCustomerDetail('{{ addslashes($cust->name) }}', '{{ $type }}', '{{ $cust->phone }}', '{{ addslashes($loc) }}', '{{ $ordersCount }}', '{{ $formattedSpend }}', '{{ $cust->npwp_path ? asset($cust->npwp_path) : '' }}')">
                                <i class="bi bi-eye fs-5"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
    </div>

    @if($customers->hasPages())
    <div class="p-4 border-top d-flex justify-content-between align-items-center">
        <small class="text-muted" style="font-size: 0.8rem;">
            Showing {{ $customers->firstItem() ?? 0 }} to {{ $customers->lastItem() ?? 0 }} of {{ $customers->total() }} entries
        </small>
        
        <div>
            {{ $customers->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

<div class="modal fade" id="customerDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Customer Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; font-size: 1.5rem; font-weight: bold;">
                        <span id="modalInitial">TS</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-1" id="modalName">Toko Kopi Senja</h5>
                    <span class="badge bg-light text-secondary border" id="modalType">Business</span>
                </div>

                <div class="bg-light p-3 rounded-3 mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Phone / WA</span>
                        <span class="fw-bold text-dark small" id="modalPhone">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Address</span>
                        <span class="fw-bold text-dark small" id="modalLoc">-</span>
                    </div>
                    <div class="border-top my-2"></div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Total Orders</span>
                        <span class="fw-bold text-dark small" id="modalOrders">0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Lifetime Spend</span>
                        <span class="fw-bold text-success small" id="modalSpend">Rp 0</span>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button id="btnViewNpwp" class="btn btn-outline-secondary fw-bold" style="display: none;" onclick="alert('Viewing Company Tax Document (NPWP)...')">
                        <i class="bi bi-file-earmark-text me-1"></i> View NPWP Document
                    </button>

                    <button class="btn btn-primary fw-bold">
                        <i class="bi bi-whatsapp me-1"></i> Chat Customer
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .filter-icon:hover { background-color: #f1f5f9 !important; color: #0d6efd !important; }
    .action-icon { display: inline-block; transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .action-icon:hover { transform: scale(1.2); color: #0d6efd !important; }
    
    .bg-success-subtle { background-color: #dcfce7 !important; color: #166534 !important; }
    .bg-warning-subtle { background-color: #fef9c3 !important; color: #854d0e !important; }
    .bg-info-subtle { background-color: #cffafe !important; color: #155e75 !important; }
    .bg-danger-subtle { background-color: #fee2e2 !important; color: #991b1b !important; }
</style>

@endsection

@section('scripts')
<script>
    function showCustomerDetail(name, type, phone, loc, orders, spend, npwpPath) {
        document.getElementById('modalName').innerText = name;
        document.getElementById('modalType').innerText = type;
        document.getElementById('modalPhone').innerText = phone;
        document.getElementById('modalLoc').innerText = loc;
        document.getElementById('modalOrders').innerText = orders + ' Orders';
        document.getElementById('modalSpend').innerText = spend;
        
        // Ambil inisial 2 huruf
        let initials = name.match(/(\b\S)?/g).join("").match(/(^\S|\S$)?/g).join("").toUpperCase();
        document.getElementById('modalInitial').innerText = initials.substring(0, 2);

        // LOGIKA TOMBOL NPWP (Hanya muncul jika type == Business & ada file)
        const npwpBtn = document.getElementById('btnViewNpwp');
        if (type === 'Business' && npwpPath) {
            npwpBtn.style.display = 'block';
            npwpBtn.onclick = function() {
                window.open(npwpPath, '_blank');
            };
        } else {
            npwpBtn.style.display = 'none';
        }

        var myModal = new bootstrap.Modal(document.getElementById('customerDetailModal'));
        myModal.show();
    }
</script>
@endsection