@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">All Users</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="/admin" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-muted text-decoration-none">Users</a></li>
            <li class="breadcrumb-item active" aria-current="page">All Users</li>
        </ol>
    </nav>
</div>

<div class="card-white p-0">
    
    <div class="p-4 border-bottom border-light">
        <form action="{{ route('admin.users.index') }}" method="GET">
            <div class="table-search-bar" style="max-width: 300px;">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search username, email...">
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-custom-header align-middle mb-0">
            <thead class="text-center">
                <tr>
                    <th>User</th>
                    <th>Account Type</th>
                    <th>Status</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Joined Date</th>
                    <th>Action</th> 
                </tr>
            </thead>
            <tbody id="auto-update-tbody">
                @forelse($users as $user)
                @php
                    $colors = ['bg-warning', 'bg-primary', 'bg-info', 'bg-danger', 'bg-secondary', 'bg-success', 'bg-dark'];
                    $initial = strtoupper(substr($user->name, 0, 2));
                    $color = $colors[crc32($user->customer_id) % count($colors)];
                    $isBusiness = $user->role === 'business';
                @endphp
                <tr class="text-center">
                    <td class="text-start">
                        <div class="d-flex align-items-center">
                            @if($user->photo)
                                <img src="{{ asset($user->photo) }}" alt="{{ $user->name }}" class="rounded-circle me-3 shadow-sm object-fit-cover border" style="width: 40px; height: 40px;">
                            @else
                                <div class="rounded-circle {{ $color }} text-white d-flex align-items-center justify-content-center me-3 fw-bold shadow-sm" style="width: 40px; height: 40px; font-size: 0.9rem;">
                                    {{ $initial }}
                                </div>
                            @endif
                            <div>
                                <h6 class="mb-0 fw-bold text-dark-heading" style="font-size: 0.9rem;">{{ $user->name }}</h6>
                                <small class="text-muted-light">{{ $user->customer_id }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        @if($isBusiness)
                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fw-normal">
                                <i class="bi bi-briefcase-fill me-1"></i> {{ $user->business_name ? 'Business' : 'Business (Inc)' }}
                            </span>
                        @else
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-normal">
                                <i class="bi bi-person-fill me-1"></i> Personal
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($user->status === 'approved')
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Approved</span>
                        @elseif($user->status === 'pending')
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                        @elseif($user->status === 'created')
                            <span class="badge bg-info-subtle text-info border border-info-subtle">Created</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Rejected</span>
                        @endif
                    </td>
                    <td class="text-dark small">{{ $user->phone_code ?? '' }}{{ $user->phone ?? '-' }}</td>
                    <td class="text-muted small">{{ $user->email }}</td>
                    <td class="text-secondary small">{{ $user->created_at->format('d M Y') }}</td>
                    
                    <td>
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <a href="{{ route('admin.users.show', $user->customer_id) }}" class="btn-action-icon text-primary p-0" title="View Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <button type="button" class="btn-action-icon text-primary border-0 bg-transparent p-0" title="Edit Email" data-bs-toggle="modal" data-bs-target="#editEmailModal{{ $user->customer_id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Edit Email Modal -->
                <div class="modal fade" id="editEmailModal{{ $user->customer_id }}" tabindex="-1" aria-labelledby="editEmailModalLabel{{ $user->customer_id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header border-bottom-0 pb-0">
                                <h5 class="modal-title fw-bold" id="editEmailModalLabel{{ $user->customer_id }}">Edit User Email</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('admin.users.update_email', $user->customer_id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <p class="text-muted small mb-4">Update the email address for <strong>{{ ($user->business_name) ? $user->business_name : $user->name }}</strong>.</p>
                                    
                                    <div class="mb-3 text-start">
                                        <label class="form-label text-dark-heading fw-semibold small">Current Email</label>
                                        <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                                    </div>
 
                                    <div class="mb-3 text-start">
                                        <label for="email{{ $user->customer_id }}" class="form-label text-dark-heading fw-semibold small">New Email</label>
                                        <input type="email" class="form-control" id="email{{ $user->customer_id }}" name="email" placeholder="Enter new email address..." required>
                                    </div>
                                    <div class="alert alert-info py-2 px-3 mb-0" style="font-size: 0.75rem;">
                                        <i class="bi bi-info-circle me-1"></i> Changing email will automatically logout the user.
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 pt-0">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 d-flex justify-content-between align-items-center border-top border-light">
        <span class="text-muted small">
            Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} entries
        </span>
        <nav>
            {{ $users->links('pagination::bootstrap-4') }}
        </nav>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Initialize smart PJAX auto refresh
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh(['#auto-update-tbody'], 15000);
    }
</script>
@endsection