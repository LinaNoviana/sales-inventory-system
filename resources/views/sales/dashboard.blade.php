@extends('layouts.sales')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Welcome back, {{ $salesUser?->name ?? 'Sales' }}!</h4>
        <small class="text-muted">{{ now()->format('l, d F Y') }}</small>
    </div>
    <a href="{{ route('sales.orders.create') }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-plus-lg me-2"></i> New Order
    </a>
</div>

{{-- Stat Cards --}}
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 p-3" style="border-radius: 16px;">
            <div class="d-flex justify-content-between h-100 flex-column" id="stat-sales-month">
                <div>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">TOTAL SALES (THIS MONTH)</small>
                    <h3 class="fw-bold text-dark mb-1 mt-2">Rp {{ number_format($totalSalesThisMonth, 0, ',', '.') }}</h3>
                </div>
                <div class="mt-auto">
                    @php
                        $target = 10000000;
                        $pct = min(round(($totalSalesThisMonth / $target) * 100, 1), 100);
                        $remaining = max($target - $totalSalesThisMonth, 0);
                        $barColor = $pct >= 100 ? 'bg-success' : ($pct >= 60 ? 'bg-primary' : 'bg-warning');
                    @endphp
                    <div class="progress mb-1" style="height: 6px; border-radius: 4px;">
                        <div class="progress-bar {{ $barColor }}" role="progressbar"
                             style="width: {{ $pct }}%;" aria-valuenow="{{ $pct }}"
                             aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    @if($pct >= 100)
                        <small class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Target Achieved!</small>
                    @else
                        <small class="text-muted">{{ $pct }}% &ndash; Rp {{ number_format($remaining, 0, ',', '.') }} to go</small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 p-3" style="border-radius: 16px;">
            <div class="d-flex justify-content-between h-100 flex-column" id="stat-earnings-month">
                <div>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">TOTAL EARNINGS (LAST MONTH)</small>
                    <h3 class="fw-bold text-dark mb-1 mt-2">Rp {{ number_format($totalSalesLastMonth, 0, ',', '.') }}</h3>
                </div>
                <div class="mt-auto">
                    <small class="text-muted">Total earnings last month</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 p-3" style="border-radius: 16px;">
            <div class="d-flex justify-content-between h-100 flex-column" id="stat-active-orders">
                <div>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">ACTIVE ORDERS (THIS MONTH)</small>
                    <h3 class="fw-bold text-dark mb-1 mt-2">{{ $activeOrders }}</h3>
                </div>
                <div class="mt-auto">
                    <small class="text-muted">Pending/On Process this month</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 p-3" style="border-radius: 16px;">
            <div class="d-flex justify-content-between h-100 flex-column" id="stat-new-customers">
                <div>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">NEW CUSTOMERS (THIS MONTH)</small>
                    <h3 class="fw-bold text-dark mb-1 mt-2">{{ $totalCustomers }}</h3>
                </div>
                <div class="mt-auto">
                    @if($newCustomersThisMonth > 0)
                        <small class="text-success fw-bold"><i class="bi bi-arrow-up"></i> {{ $newCustomersThisMonth }} New this month</small>
                    @else
                        <small class="text-muted">No new customers this month</small>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Sales Performance Chart --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold text-dark m-0">Sales Performance</h6>
                    <form action="{{ route('sales.dashboard') }}" method="GET" class="d-flex align-items-center">
                        <select name="year" class="form-select form-select-sm border-0 bg-light fw-bold text-dark text-center shadow-none" style="border-radius: 8px; font-size: 0.75rem; width: auto;" onchange="this.form.submit()">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ $filterYear == $year ? 'selected' : '' }} {{ $year > now()->year ? 'disabled' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <canvas id="salesChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark m-0">Recent Orders</h6>
                <a href="{{ route('sales.orders.history') }}" class="text-decoration-none fw-bold small text-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 text-secondary text-uppercase small border-0" style="font-size: 0.7rem;">Customer</th>
                            <th class="text-center text-secondary text-uppercase small border-0" style="font-size: 0.7rem;">Amount</th>
                            <th class="pe-4 text-center text-secondary text-uppercase small border-0" style="font-size: 0.7rem;">Status</th>
                        </tr>
                    </thead>
                    <tbody id="auto-update-tbody">
                        @forelse($recentOrders as $order)
                        @php
                            $st = strtolower($order->status ?? '');
                            $badgeColor = match($st) {
                                'pending'    => 'warning',
                                'processing' => 'info',
                                'shipped'    => 'primary',
                                'delivered'  => 'success',
                                'cancelled'  => 'danger',
                                default      => 'secondary'
                            };
                            $badgeLabel = ucfirst($order->status ?? '-');
                        @endphp
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="d-block fw-bold text-dark small">{{ $order->customer?->name ?? 'Customer' }}</span>
                                <small class="text-muted" style="font-size: 0.7rem;">#{{ $order->order_id }}</small>
                            </td>
                            <td class="fw-bold text-dark small text-center">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="pe-4 text-center">
                                <span class="badge bg-{{ $badgeColor }}-subtle text-{{ $badgeColor }} px-2 py-1 rounded-2" style="font-size: 0.7rem;">{{ $badgeLabel }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted small">
                                <i class="bi bi-inbox d-block fs-4 mb-1"></i>
                                No orders yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-subtle { background-color: #dcfce7 !important; color: #166534 !important; }
    .bg-warning-subtle { background-color: #fef9c3 !important; color: #854d0e !important; }
    .bg-danger-subtle  { background-color: #fee2e2 !important; color: #991b1b !important; }
    .bg-info-subtle    { background-color: #cffafe !important; color: #155e75 !important; }
    .bg-primary-subtle { background-color: #dbeafe !important; color: #1e40af !important; }
    .table > :not(caption) > * > * { border-bottom-width: 1px; }
    .table tr:last-child td { border-bottom: 0; }
</style>

@endsection

@section('scripts')
<script>
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($monthLabels),
                datasets: [{
                    label: 'Sales (Juta Rp)',
                    data: @json($monthlyData),
                    backgroundColor: '#0d6efd',
                    borderRadius: 6,
                    barThickness: 22
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => 'Rp ' + ctx.parsed.y.toFixed(2) + ' Jt'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], drawBorder: false },
                        ticks: { font: { size: 10 }, callback: v => v + ' Jt' }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    }

    // Initialize smart PJAX auto refresh
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh([
            '#stat-sales-month',
            '#stat-earnings-month',
            '#stat-active-orders',
            '#stat-new-customers',
            '#auto-update-tbody'
        ], 15000);
    }
</script>
@endsection