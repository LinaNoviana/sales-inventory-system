@extends('layouts.admin')

@section('content')

<div class="row g-3 mb-4">
    
    <div class="col-xxl-3 col-md-6">
        <div class="card-white card-stat stat-sales h-100">
            <div class="d-flex flex-column justify-content-center" id="stat-total-sales">
                <p class="mb-1 text-muted-light small text-uppercase fw-bold">Total Orders</p>
                <h4 class="fw-bold text-dark-heading mb-0">{{ number_format($totalSales ?? 0) }}</h4>
                <small class="{{ ($ordersPaidChange ?? 0) >= 0 ? 'text-success' : 'text-danger' }} fw-semibold mt-1">
                    <i class="bi bi-arrow-{{ ($ordersPaidChange ?? 0) >= 0 ? 'up' : 'down' }}-short"></i> {{ abs($ordersPaidChange ?? 0) }}%
                </small>
            </div>
            <div class="icon-box-stat"><i class="bi bi-bag-check"></i></div>
        </div>
    </div>

    <div class="col-xxl-3 col-md-6">
        <div class="card-white card-stat stat-income h-100">
            <div class="d-flex flex-column justify-content-center" style="min-width: 0;" id="stat-total-income">
                <p class="mb-1 text-muted-light small text-uppercase fw-bold">Total Income</p>
                <h4 class="fw-bold text-dark-heading mb-0" style="font-size: 1.25rem;">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</h4>
                <small class="{{ ($incomeChange ?? 0) >= 0 ? 'text-success' : 'text-danger' }} fw-semibold mt-1">
                    <i class="bi bi-arrow-{{ ($incomeChange ?? 0) >= 0 ? 'up' : 'down' }}-short"></i> {{ abs($incomeChange ?? 0) }}%
                </small>
            </div>
            <div class="icon-box-stat ms-3"><i class="bi bi-currency-dollar"></i></div>
        </div>
    </div>

    <div class="col-xxl-3 col-md-6">
        <div class="card-white card-stat stat-orders h-100">
            <div class="d-flex flex-column justify-content-center" id="stat-orders-paid">
                <p class="mb-1 text-muted-light small text-uppercase fw-bold">Orders Paid</p>
                <h4 class="fw-bold text-dark-heading mb-0">{{ number_format($ordersPaid ?? 0) }}</h4>
                <small class="{{ ($salesChange ?? 0) >= 0 ? 'text-success' : 'text-danger' }} fw-semibold mt-1">
                    <i class="bi bi-arrow-{{ ($salesChange ?? 0) >= 0 ? 'up' : 'down' }}-short"></i> {{ abs($salesChange ?? 0) }}%
                </small>
            </div>
            <div class="icon-box-stat"><i class="bi bi-file-earmark-text"></i></div>
        </div>
    </div>

    <div class="col-xxl-3 col-md-6">
        <div class="card-white card-stat h-100">
            <div class="d-flex flex-column justify-content-center">
                <p class="mb-1 text-muted-light small text-uppercase fw-bold">Website Visitors</p>
                <h4 class="fw-bold text-dark-heading mb-0" id="realtime-visitors">{{ number_format($totalPageViews ?? 0) }}</h4>
                <small id="realtime-visitors-change" class="{{ ($pageViewsChange ?? 0) >= 0 ? 'text-success' : 'text-danger' }} fw-semibold mt-1">
                    <i class="bi bi-arrow-{{ ($pageViewsChange ?? 0) >= 0 ? 'up' : 'down' }}-short"></i> {{ abs($pageViewsChange ?? 0) }}%
                </small>
            </div>
            <div class="icon-box-stat" style="background: rgba(111,66,193,0.1); color: #6f42c1;"><i class="bi bi-eye"></i></div>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card-white p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="text-dark-heading fw-bold mb-1">Revenue</h5>
                    <h3 class="fw-bold text-dark-heading mb-0">Rp {{ number_format($quarterRevenueTotal ?? 0, 0, ',', '.') }}</h3>
                </div>
                <div>
                    <select class="form-select form-select-sm form-select-sm-custom" onchange="updateChartFilter('q', this.value)">
                        @foreach($quarterOptions ?? [] as $opt)
                            <option value="{{ $opt['value'] }}" {{ $opt['selected'] ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-white p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="text-dark-heading fw-bold mb-1">Website Visitors</h5>
                    <h3 class="fw-bold text-dark-heading mb-0" id="visitors-chart-total">{{ number_format($quarterVisitorsTotal ?? 0) }}</h3>
                </div>
                <div>
                    <select class="form-select form-select-sm form-select-sm-custom" onchange="updateChartFilter('q', this.value)">
                        @foreach($quarterOptions ?? [] as $opt)
                            <option value="{{ $opt['value'] }}" {{ $opt['selected'] ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="height: 300px;">
                <canvas id="visitorsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card-white p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="text-dark-heading fw-bold mb-0">Sales by Category</h5>
                <div>
                    <select class="form-select form-select-sm form-select-sm-custom" onchange="updateChartFilter('category_month', this.value)">
                        @foreach($monthOptions ?? [] as $opt)
                            <option value="{{ $opt['value'] }}" {{ $opt['selected'] ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="height: 250px; position: relative;">
                <canvas id="salesCategoryChart"></canvas>
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                    <span class="text-muted-light small d-block">Total Sales</span>
                    <h4 class="fw-bold text-dark-heading mb-0 fs-5">Rp {{ number_format($categoryMonthTotal ?? 0, 0, ',', '.') }}</h4>
                </div>
            </div>
            <div class="chart-legend mt-4 d-flex justify-content-center gap-3 flex-wrap">
                @php
                    $colors = ['#ffa40a', '#28a745', '#007bff', '#dc3545', '#6f42c1', '#20c997'];
                    $colorIndex = 0;
                @endphp
                @foreach($salesByCategory ?? [] as $category)
                    <div class="legend-item d-flex align-items-center small text-muted">
                        <span class="legend-color rounded-circle me-2" style="background: {{ $colors[$colorIndex % count($colors)] }}; width:10px; height:10px;"></span> {{ $category->category ?? 'Other' }}
                    </div>
                    @php $colorIndex++; @endphp
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-white p-0">
            <div class="p-4 d-flex justify-content-between align-items-center border-bottom border-light">
                <h5 class="text-dark-heading fw-bold mb-0">Top Selling Products</h5>
                <div class="card-header-actions d-flex gap-2">
                    
                    <div class="input-group input-group-sm" style="width: 200px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="productSearch" class="form-control border-start-0 ps-0" placeholder="Search product...">
                    </div>
                    
                    <select id="periodFilter" class="form-select form-select-sm form-select-sm-custom" style="width: auto;">
                        <option value="{{ date('M Y') }}" selected>{{ date('M Y') }}</option>
                        <option value="{{ date('M Y', strtotime('-1 month')) }}">{{ date('M Y', strtotime('-1 month')) }}</option>
                    </select>

                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-custom-header mb-0 align-middle">
                    <thead class="bg-light text-uppercase small text-muted text-center align-middle">
                        <tr>
                            <th class="py-3 border-0">Products</th>
                            <th class="py-3 border-0 text-nowrap">Size</th>
                            <th class="py-3 border-0 text-nowrap">Total Qty</th>
                            <th class="py-3 border-0 text-nowrap">Total Amount</th>
                        </tr>
                    </thead>
                    <tbody id="topProductsTableBody">
                        </tbody>
                </table>
                <div id="noDataMessage" class="text-center py-4 text-muted small d-none">
                    <i class="bi bi-search me-1"></i> No products found.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function updateChartFilter(key, value) {
        const url = new URL(window.location.href);
        url.searchParams.set(key, value);
        window.location.href = url.href;
    }

    // --- 1. DATA DARI DATABASE ---
    // Ambil data top products dari controller
    const topProductsData = @json($topProducts ?? []);
    const allProductsData = @json($products ?? []);

    // Mapping data untuk tabel dashboard
    const productsData = {
        '{{ date('M Y') }}': topProductsData.map(item => {
            // Tentukan status badge berdasarkan stock_status dari database
            let statusBadge = 'out';
            if (item.stock_status === 'In Stock') statusBadge = 'in';
            else if (item.stock_status === 'Low Stock') statusBadge = 'low';

            return {
                name: item.name,
                size: item.size,
                qty: item.qty,
                stock: item.total_stock,
                status: statusBadge, 
                amount: item.amount,
                img: item.img
            };
        }),
        '{{ date('M Y', strtotime('-1 month')) }}': [] // Data bulan sebelumnya bisa ditambahkan nanti
    };

    // --- 2. FUNGSI RENDER TABEL (TETAP SAMA) ---
    function renderTable(period, searchTerm = '') {
        const tableBody = document.getElementById('topProductsTableBody');
        const noDataMsg = document.getElementById('noDataMessage');
        tableBody.innerHTML = ''; 

        let data = productsData[period] || [];

        if (searchTerm) {
            data = data.filter(item => 
                item.name.toLowerCase().includes(searchTerm.toLowerCase())
            );
        }

        if (data.length === 0) {
            noDataMsg.classList.remove('d-none');
        } else {
            noDataMsg.classList.add('d-none');
            
            data.forEach(item => {
                let badgeClass = '';
                let stockText = '';
                // Logic Badge
                if(item.status === 'in') {
                    badgeClass = 'bg-success bg-opacity-10 text-success';
                    stockText = `In Stock (${item.stock})`; // Menampilkan stok asli
                } else if (item.status === 'low') {
                    badgeClass = 'bg-warning bg-opacity-10 text-warning';
                    stockText = `Low Stock (${item.stock})`;
                } else {
                    badgeClass = 'bg-danger bg-opacity-10 text-danger';
                    stockText = 'Out of Stock';
                }

                const row = `
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="${item.img}" class="product-cell-img me-3 rounded" style="width:40px; height:40px; object-fit:cover;">
                                <h6 class="text-dark-heading mb-0 fw-bold ms-3" style="font-size: 0.9rem;">${item.name}</h6>
                            </div>
                        </td>
                        <td class="text-center align-middle text-nowrap"><small class="text-muted-light">${item.size}</small></td>
                        <td class="text-center align-middle fw-semibold">${item.qty}</td>
                        <td class="text-center align-middle fw-bold text-dark-heading">Rp ${item.amount.toLocaleString('id-ID')}</td>
                    </tr>
                `;
                tableBody.innerHTML += row;
            });
        }
    }

    // --- 3. EVENT LISTENERS & CHART (TETAP SAMA) ---
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('productSearch');
        const periodSelect = document.getElementById('periodFilter');
        
        // Render awal
        renderTable(periodSelect.value);

        searchInput.addEventListener('input', function(e) {
            renderTable(periodSelect.value, e.target.value);
        });

        periodSelect.addEventListener('change', function(e) {
            searchInput.value = ''; 
            renderTable(e.target.value);
        });
    });

    // Chart Revenue dengan data dari database
    const ctxRevenue = document.getElementById('revenueChart');
    if(ctxRevenue){
        const revenueData = @json($revenueData ?? []);
        const revenueLabels = @json($revenueLabels ?? []);
        new Chart(ctxRevenue, {
            type: 'bar',
            data: {
                labels: revenueLabels.length > 0 ? revenueLabels : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue',
                    data: revenueData.length > 0 ? revenueData : [0, 0, 0, 0, 0, 0],
                    backgroundColor: '#FFA500', 
                    borderRadius: 4,
                    barThickness: 20
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { borderDash: [5, 5], drawBorder: false }, 
                        ticks: { 
                            font: { size: 10 },
                            callback: function(value) {
                                return value.toFixed(1) + 'jt';
                            }
                        } 
                    },
                    x: { grid: { display: false, drawBorder: false }, ticks: { font: { size: 10 } } }
                }
            }
        });
    }

    // Chart Website Visitors
    const ctxVisitors = document.getElementById('visitorsChart');
    if(ctxVisitors){
        const visitorsData = @json($visitorsData ?? []);
        const visitorsLabels = @json($visitorsLabels ?? []);
        
        new Chart(ctxVisitors, {
            type: 'bar',
            data: {
                labels: visitorsLabels.length > 0 ? visitorsLabels : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Visitors',
                    data: visitorsData.length > 0 ? visitorsData : [0, 0, 0, 0, 0, 0],
                    backgroundColor: '#6f42c1', 
                    borderRadius: 4,
                    barThickness: 20
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { borderDash: [5, 5], drawBorder: false }, 
                        ticks: { 
                            font: { size: 10 },
                        } 
                    },
                    x: { grid: { display: false, drawBorder: false }, ticks: { font: { size: 10 } } }
                }
            }
        });
    }

    // Chart Sales by Category dengan data dari database
    const ctxCategory = document.getElementById('salesCategoryChart');
    if(ctxCategory){
        const salesByCategory = @json($salesByCategory ?? []);
        const colors = ['#ffa40a', '#28a745', '#007bff', '#dc3545', '#6f42c1', '#20c997'];
        
        const categoryLabels = salesByCategory.map(item => item.category || 'Other');
        const categoryData = salesByCategory.map(item => parseFloat(item.total) / 1000000); // Convert to millions
        const categoryColors = salesByCategory.map((item, index) => colors[index % colors.length]);
        
        new Chart(ctxCategory, {
            type: 'doughnut',
            data: {
                labels: categoryLabels.length > 0 ? categoryLabels : ['No Data'],
                datasets: [{
                    data: categoryData.length > 0 ? categoryData : [1],
                    backgroundColor: categoryColors.length > 0 ? categoryColors : ['#cccccc'], 
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%', 
                plugins: { legend: { display: false } }
            }
        });
    }

    // Auto update Website Visitors via AJAX Polling every 5 seconds
    setInterval(() => {
        fetch('{{ route("admin.dashboard.realtime") }}')
            .then(response => response.json())
            .then(data => {
                const el = document.getElementById('realtime-visitors');
                if (el && el.innerText !== data.totalPageViews) {
                    el.innerText = data.totalPageViews;
                    // Flash effect to show it updated
                    el.style.transition = 'color 0.3s ease';
                    const originalColor = el.style.color;
                    el.style.color = '#6f42c1';
                    setTimeout(() => { el.style.color = originalColor; }, 500);
                }

                const changeEl = document.getElementById('realtime-visitors-change');
                if (changeEl && data.pageViewsChange !== undefined) {
                    const isPositive = data.pageViewsChange >= 0;
                    changeEl.className = `${isPositive ? 'text-success' : 'text-danger'} fw-semibold mt-1`;
                    changeEl.innerHTML = `<i class="bi bi-arrow-${isPositive ? 'up' : 'down'}-short"></i> ${Math.abs(data.pageViewsChange)}%`;
                }
            })
            .catch(error => console.error('Error fetching realtime stats:', error));
    }, 5000);

    // Initialize smart PJAX auto refresh for main statistic cards
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh([
            '#stat-total-sales',
            '#stat-total-income',
            '#stat-orders-paid'
        ], 15000);
    }
</script>
@endsection