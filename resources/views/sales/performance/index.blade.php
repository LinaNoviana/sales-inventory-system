@extends('layouts.sales')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">My Performance</h4>
        <small class="text-muted">Track your sales target and achievements.</small>
    </div>
    
    <div class="d-flex gap-2">
        <select class="form-select fw-bold text-secondary border-0 bg-white shadow-sm" style="width: 150px;">
            <option selected>This Month</option>
            <option>Last Month</option>
            <option>This Year</option>
        </select>
        <button class="btn btn-white border-0 shadow-sm text-secondary"><i class="bi bi-download"></i></button>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <small class="text-muted text-uppercase fw-bold">Total Sales</small>
                        <h4 class="fw-bold text-dark mb-0 mt-1">Rp 185.000.000</h4>
                    </div>
                    <div class="p-2 bg-success-subtle text-success rounded-3">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center small">
                    <span class="text-success fw-bold me-2"><i class="bi bi-arrow-up-right"></i> +12.5%</span>
                    <span class="text-muted">vs last month</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <small class="text-muted text-uppercase fw-bold">Orders Done</small>
                        <h4 class="fw-bold text-dark mb-0 mt-1">24</h4>
                    </div>
                    <div class="p-2 bg-primary-subtle text-primary rounded-3">
                        <i class="bi bi-bag-check fs-4"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center small">
                    <span class="text-success fw-bold me-2"><i class="bi bi-arrow-up-right"></i> +4</span>
                    <span class="text-muted">new orders</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <small class="text-muted text-uppercase fw-bold">New Leads</small>
                        <h4 class="fw-bold text-dark mb-0 mt-1">8</h4>
                    </div>
                    <div class="p-2 bg-warning-subtle text-warning rounded-3">
                        <i class="bi bi-person-plus fs-4"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center small">
                    <span class="text-danger fw-bold me-2"><i class="bi bi-arrow-down-right"></i> -2</span>
                    <span class="text-muted">vs last month</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <small class="text-muted text-uppercase fw-bold">Target</small>
                        <h4 class="fw-bold text-dark mb-0 mt-1">92.5%</h4>
                    </div>
                    <div class="p-2 bg-info-subtle text-info rounded-3">
                        <i class="bi bi-bullseye fs-4"></i>
                    </div>
                </div>
                <div class="progress" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: 92.5%" aria-valuenow="92.5" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted mt-2 d-block">Rp 15jt more to reach target</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0">Sales Analytics</h6>
                <button class="btn btn-sm btn-light text-muted"><i class="bi bi-three-dots"></i></button>
            </div>
            <div class="card-body p-4">
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold text-dark mb-0">Top Selling Products</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <tbody class="border-top-0">
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-1 me-3"><i class="bi bi-box-seam text-secondary"></i></div>
                                        <div>
                                            <span class="d-block fw-bold text-dark small">Sumatra Mandeling</span>
                                            <small class="text-muted" style="font-size: 0.7rem;">320 kg sold</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="pe-4 text-end fw-bold text-dark small">Rp 57.6jt</td>
                            </tr>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-1 me-3"><i class="bi bi-box-seam text-secondary"></i></div>
                                        <div>
                                            <span class="d-block fw-bold text-dark small">Aceh Gayo Special</span>
                                            <small class="text-muted" style="font-size: 0.7rem;">210 kg sold</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="pe-4 text-end fw-bold text-dark small">Rp 40.9jt</td>
                            </tr>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-1 me-3"><i class="bi bi-box-seam text-secondary"></i></div>
                                        <div>
                                            <span class="d-block fw-bold text-dark small">Bali Kintamani</span>
                                            <small class="text-muted" style="font-size: 0.7rem;">150 kg sold</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="pe-4 text-end fw-bold text-dark small">Rp 36.0jt</td>
                            </tr>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-1 me-3"><i class="bi bi-box-seam text-secondary"></i></div>
                                        <div>
                                            <span class="d-block fw-bold text-dark small">Toraja Kalosi</span>
                                            <small class="text-muted" style="font-size: 0.7rem;">95 kg sold</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="pe-4 text-end fw-bold text-dark small">Rp 19.9jt</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 text-center pb-3">
                <a href="#" class="text-decoration-none small fw-bold">View All Products</a>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-subtle { background-color: #dcfce7 !important; color: #166534 !important; }
    .bg-primary-subtle { background-color: #dbeafe !important; color: #1e40af !important; }
    .bg-warning-subtle { background-color: #fef9c3 !important; color: #854d0e !important; }
    .bg-info-subtle { background-color: #cffafe !important; color: #155e75 !important; }
</style>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Revenue (in Millions)',
                data: [35, 42, 38, 70],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#0d6efd',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5] }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endsection