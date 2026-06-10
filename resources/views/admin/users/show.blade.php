@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark-heading mb-1">User Profile</h4>
        <small class="text-muted">Detailed information for user {{ $user->customer_id }}</small>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Users
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-white p-4 text-center mb-4">
            @php
                $initial = strtoupper(substr($user->name, 0, 2));
                $colorMap = ['personal' => 'bg-success', 'business' => 'bg-primary'];
                $avatarColor = $colorMap[$user->role] ?? 'bg-secondary';
            @endphp
            
            @if($user->photo)
                <div class="mb-3 d-flex justify-content-center">
                    <img src="{{ asset($user->photo) }}" alt="{{ $user->name }}" class="rounded-circle shadow-sm object-fit-cover border" style="width: 80px; height: 80px;">
                </div>
            @else
                <div class="rounded-circle {{ $avatarColor }} text-white d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold shadow-sm" style="width: 80px; height: 80px; font-size: 2rem;">
                    {{ $initial }}
                </div>
            @endif
            <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
            <p class="text-muted small mb-3">{{ $user->customer_id }}</p>
            
            @if($user->role === 'business')
                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fw-normal mb-4">
                    <i class="bi bi-building me-1"></i> Business Account
                </span>
            @elseif($user->role === 'personal')
                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-normal mb-4">
                    <i class="bi bi-person-fill me-1"></i> Personal Account
                </span>
            @else
                <span class="badge rounded-pill bg-secondary-subtle text-secondary border px-3 py-2 fw-normal mb-4">
                    <i class="bi bi-shield me-1"></i> {{ ucfirst($user->role) }}
                </span>
            @endif

            <div class="d-flex flex-column text-start gap-3 border-top pt-4">
                <div>
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Email</small>
                    <div class="fw-bold text-dark" style="font-size:0.9rem;">{{ $user->email }}</div>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Phone</small>
                    <div class="fw-bold text-dark" style="font-size:0.9rem;">{{ $user->phone_code ?? '' }}{{ $user->phone ?? '-' }}</div>
                </div>
                @if($user->address)
                <div>
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Address</small>
                    <div class="text-dark" style="font-size:0.88rem; line-height:1.5;">{{ $user->address }}</div>
                </div>
                @endif
                @if($user->role === 'business' && $user->business_name)
                <div>
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Nama Perusahaan</small>
                    <div class="fw-bold text-dark" style="font-size:0.9rem;">{{ $user->business_name }}</div>
                </div>
                @endif
                @if($user->npwp_path)
                <div>
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">NPWP</small>
                    <div>
                        <a href="{{ asset('storage/' . $user->npwp_path) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                            <i class="bi bi-file-earmark-text me-1"></i> Lihat NPWP
                        </a>
                    </div>
                </div>
                @endif
                <div>
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Joined Date</small>
                    <div class="fw-bold text-dark" style="font-size:0.9rem;">{{ $user->created_at->format('d M Y') }}</div>
                </div>
            </div>
        </div>

        <div class="card-white p-4">
            <h6 class="fw-bold text-dark mb-3">Account Actions</h6>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', ($user->phone_code ?? '62') . $user->phone) }}" target="_blank" class="btn btn-outline-success w-100 mb-2">
                <i class="bi bi-whatsapp me-2"></i> Chat via WhatsApp
            </a>
        </div>
    </div>

    <div class="col-lg-8">
        
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card-white p-3 d-flex align-items-center border-start border-2 border-success">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="bi bi-bag-check fs-5"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block fw-bold">Total Orders</small>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalOrders }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-white p-3 d-flex align-items-center border-start border-2 border-primary">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="bi bi-currency-dollar fs-5"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block fw-bold">Total Spent</small>
                        <h4 class="fw-bold mb-0 text-dark">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-white p-0">
            <div class="p-4 border-bottom border-light">
                <h6 class="fw-bold text-dark mb-0">Recent Order History</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 py-3 border-0">Order ID</th>
                            <th class="py-3 border-0">Date</th>
                            <th class="py-3 border-0">Amount</th>
                            <th class="py-3 border-0">Order Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td class="ps-4 fw-bold text-dark small">{{ $order->order_id }}</td>
                            <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="fw-bold small">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $status = $order->delivery_status;
                                    $badgeClass = 'bg-secondary-subtle text-secondary';
                                    if ($status === 'Pending') $badgeClass = 'bg-warning-subtle text-warning';
                                    elseif ($status === 'Processing') $badgeClass = 'bg-primary-subtle text-primary';
                                    elseif ($status === 'Delivered') $badgeClass = 'bg-success-subtle text-success';
                                    elseif ($status === 'Cancelled') $badgeClass = 'bg-danger-subtle text-danger';
                                    elseif (in_array($status, ['Shipped', 'On Delivery'])) $badgeClass = 'bg-info-subtle text-info';
                                @endphp
                                <span class="badge {{ $badgeClass }} px-3 py-1 rounded-2">{{ $status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">No paid orders yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 text-center border-top">
                <a href="{{ route('admin.orders.index') }}?search={{ $user->name }}" class="text-decoration-none text-primary small fw-bold">View All Orders</a>
            </div>
        </div>

    </div>
</div>

@endsection