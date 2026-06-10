@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">New Customer Requests</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="/admin" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/admin/users" class="text-muted text-decoration-none">Users</a></li>
            <li class="breadcrumb-item active" aria-current="page">New Request</li>
        </ol>
    </nav>
</div>

<div class="alert alert-light-blue d-flex align-items-center mb-4" role="alert">
    <i class="bi bi-info-circle-fill me-2 fs-5 text-primary"></i>
    <div class="small">
        <span class="fw-bold">Pending Approval:</span> These accounts cannot log in until you approve them.
    </div>
</div>

<div class="card-white p-0">
    <div class="p-4 border-bottom border-light">
        <div class="table-search-bar" style="max-width: 300px;">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search company, PIC...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-custom-header align-middle mb-0">
            <thead class="text-center">
                <tr>
                    <th>Company Name</th>
                    <th>PIC Name</th>
                    <th>Contact Info</th>
                    <th>Register Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="auto-update-tbody">
                @forelse($requests as $req)
                <tr class="text-center">
                    <td class="text-start">
                        <div class="d-flex align-items-center">
                            <div class="rounded bg-light d-flex align-items-center justify-content-center me-3 border" style="width: 40px; height: 40px;">
                                <i class="bi bi-building text-muted"></i>
                            </div>
                            <div>
                                <h6 class="text-dark-heading mb-0 fw-bold" style="font-size: 0.9rem;">{{ $req->business_name }}</h6>
                                <small class="text-muted-light">Business Account</small>
                            </div>
                        </div>
                    </td>
                    <td class="fw-bold text-dark">{{ $req->name }}</td>
                    <td>
                        <div class="d-flex flex-column small">
                            <span class="text-dark mb-1"><i class="bi bi-whatsapp text-success me-1"></i> {{ $req->phone_code }}{{ $req->phone }}</span>
                            <span class="text-muted"><i class="bi bi-envelope me-1"></i> {{ $req->email }}</span>
                        </div>
                    </td>
                    <td class="text-muted small">{{ $req->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn-action-icon text-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#distributorDetailModal"
                                    onclick="fillData('{{ $req->business_name }}', '{{ $req->name }}', '{{ $req->email }}', '{{ $req->phone_code }}{{ $req->phone }}', '{{ $req->address }}', '{{ $req->npwp_path ? asset('storage/' . $req->npwp_path) : '' }}')"
                                    title="View Detail">
                                <i class="bi bi-eye"></i>
                            </button>
                            
                            <!-- Approve Form -->
                            <form action="{{ route('admin.users.approve', $req->customer_id) }}" method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to approve {{ $req->business_name }}?')">
                                @csrf
                                <button type="submit" class="btn-action-icon text-success border-0 bg-transparent" title="Approve">
                                    <i class="bi bi-check-lg" style="font-size: 1.3rem;"></i>
                                </button>
                            </form>

                            <!-- Reject Button (Triggers Modal) -->
                            <button class="btn-action-icon text-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->customer_id }}" title="Reject">
                                <i class="bi bi-x-lg" style="font-size: 1.1rem;"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Reject Modal for this user -->
                <div class="modal fade" id="rejectModal{{ $req->customer_id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-4">
                            <form action="{{ route('admin.users.reject', $req->customer_id) }}" method="POST">
                                @csrf
                                <div class="modal-header border-bottom-0 pb-0">
                                    <h5 class="modal-title fw-bold text-danger">Reject Business Account</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <p class="mb-3">Are you sure you want to reject the registration application for <strong>{{ $req->business_name }}</strong>?</p>
                                    <div class="mb-3">
                                        <label for="reason" class="form-label fw-bold small text-muted text-uppercase">Reason for Rejection (sent via email)</label>
                                        <textarea name="reason" rows="3" class="form-control" required placeholder="e.g. NPWP document is illegible..."></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger fw-bold">Confirm Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-check-circle fs-2 d-block mb-2 text-success"></i>
                        No pending requests at the moment.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

     <div class="p-4 d-flex justify-content-between align-items-center border-top border-light">
        <span class="text-muted small">Showing pending requests ({{ $requests->count() }})</span>
    </div>
</div>

<div class="modal fade" id="distributorDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Customer Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                    <div class="rounded bg-white d-flex align-items-center justify-content-center me-3 border" style="width: 50px; height: 50px;">
                        <i class="bi bi-building fs-4 text-accent"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0" id="modal-company">Loading...</h5>
                        <small class="text-muted">Registered Customer</small>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="small text-muted fw-bold text-uppercase">PIC Name</label>
                        <p class="fw-bold text-dark mb-0" id="modal-pic">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="small text-muted fw-bold text-uppercase">Email</label>
                        <p class="fw-bold text-dark mb-0" id="modal-email">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="small text-muted fw-bold text-uppercase">WhatsApp</label>
                        <p class="fw-bold text-dark mb-0" id="modal-phone">-</p>
                    </div>
                    <div class="col-12">
                        <label class="small text-muted fw-bold text-uppercase">Company Address</label>
                        <p class="text-dark mb-0" style="line-height: 1.5;" id="modal-address">-</p>
                    </div>
                    <div class="col-12">
                        <label class="small text-muted fw-bold text-uppercase">Business Documents</label>
                        <div class="d-flex gap-2 mt-1">
                            <a href="#" id="modal-npwp" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-pdf me-1"></i> View NPWP</a>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-light fw-bold w-100" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/user-request.js') }}"></script>
    <script>
        // Initialize smart PJAX auto refresh
        if (typeof initAutoRefresh === 'function') {
            initAutoRefresh(['#auto-update-tbody'], 15000);
        }
    </script>
@endsection