@extends('layouts.admin')

@section('content')
<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-calendar { box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important; border: none !important; border-radius: 12px !important; }
    .btn-quick { padding: 5px 12px; font-size: 0.75rem; border-radius: 6px; transition: all 0.2s; }
    .btn-quick:hover { background: #e9ecef; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark-heading mb-1">Report Archives</h4>
        <small class="text-muted">Download and manage monthly statements.</small>
    </div>
</div>

<div class="row">
    
    <div class="col-12 mb-4">
        <div class="card-white p-4" style="background: #f8f9fa; border: 1px dashed #dee2e6;">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary text-white rounded p-2 me-2">
                    <i class="bi bi-sliders2"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-0">Custom Report Generator</h6>
                    <small class="text-muted">Select report type to view archives.</small>
                </div>
            </div>

            <form action="{{ route('admin.report.index') }}" method="GET" class="row g-3" id="generatorForm">
                <input type="hidden" name="start_date" id="start_date" value="{{ request('start_date') }}">
                <input type="hidden" name="end_date" id="end_date" value="{{ request('end_date') }}">
                
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted">Select Date Range</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar3"></i></span>
                        <input type="text" id="date_picker" class="form-control bg-white border-start-0" placeholder="Pick a range..." readonly required>
                    </div>
                </div>

                <div class="col-md-7 d-flex align-items-end gap-2">
                    <button type="submit" name="action" value="load" class="btn btn-primary fw-bold shadow-sm px-4">
                        <i class="bi bi-calendar-plus me-1"></i> Add to View
                    </button>
                </div>

                <div class="col-12 mt-2">
                    <div class="d-flex gap-2 align-items-center">
                        <small class="text-muted fw-bold me-1">Quick Select:</small>
                        <button type="button" class="btn btn-light border btn-quick" onclick="setRange('this-month')">This Month</button>
                        <button type="button" class="btn btn-light border btn-quick" onclick="setRange('last-month')">Last Month</button>
                        <button type="button" class="btn btn-light border btn-quick" onclick="setRange('this-year')">This Year</button>
                        <button type="button" class="btn btn-light border btn-quick" onclick="setRange('custom')">Reset</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-12">
        <div class="card-white p-0">
            
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0" id="tableTitle">Generated Sales Statements</h6>
                <button type="button" class="btn btn-sm btn-outline-danger border" onclick="window.location.href='{{ route('admin.report.index', ['clear' => 1]) }}'"><i class="bi bi-trash"></i> Reset Table</button>
            </div>
            
            <div id="view-sales" class="report-view">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light small text-uppercase text-muted text-center align-middle">
                            <tr>
                                <th class="py-3">Month / Period</th>
                                <th>Total Orders</th>
                                <th>Total Revenue</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($periodSales as $sales)
                            <tr class="text-center">
                                <td class="text-start ps-4 py-3">
                                    <span class="d-block fw-bold text-dark">{{ $sales['period_label'] }}</span>
                                    <small class="text-muted">Generated Statement</small>
                                </td>
                                <td class="text-muted">{{ $sales['total_orders'] }} Orders</td>
                                <td class="fw-bold text-dark">Rp {{ number_format($sales['total_revenue'], 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-2">
                                        {{ $sales['status'] }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button onclick="downloadReport('{{ $sales['start_date'] }}', '{{ $sales['end_date'] }}')" class="btn btn-sm btn-white border text-success">
                                            <i class="bi bi-file-earmark-pdf"></i> PDF
                                        </button>
                                        <a href="{{ route('admin.report.index', ['remove' => $sales['index']]) }}" class="btn btn-sm btn-white border text-danger" onclick="return confirm('Remove this statement from view?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No sales data available.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const yesterday = new Date();
        yesterday.setDate(yesterday.getDate() - 1);

        const fp = flatpickr("#date_picker", {
            mode: "range",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d M Y",
            maxDate: yesterday, // Batasi hanya sampai kemarin
            onClose: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    document.getElementById('start_date').value = instance.formatDate(selectedDates[0], "Y-m-d");
                    document.getElementById('end_date').value = instance.formatDate(selectedDates[1], "Y-m-d");
                }
            }
        });

        // Set initial values if they exist in URL
        const start = "{{ request('start_date') }}";
        const end = "{{ request('end_date') }}";
        if (start && end) {
            fp.setDate([start, end]);
        }
    });

    function setRange(type) {
        const today = new Date();
        const yesterday = new Date();
        yesterday.setDate(today.getDate() - 1);

        const year = today.getFullYear();
        const month = today.getMonth();
        let start, end;
        
        switch(type) {
            case 'this-month':
                start = new Date(year, month, 1);
                // Jika hari ini tanggal 1, maka "this month" akan mengarah ke rentang kosong atau kemarin
                end = yesterday < start ? start : yesterday; 
                if (yesterday < start) {
                    // Fallback jika baru ganti bulan (tanggal 1), tarik bulan lalu saja atau biarkan user pilih
                    alert("Data for this month is not yet finalized (starts from today). Showing data up to yesterday.");
                }
                break;
            case 'last-month':
                start = new Date(year, month - 1, 1);
                end = new Date(year, month, 0); 
                break;
            case 'this-year':
                start = new Date(year, 0, 1);
                end = yesterday;
                break;
            case 'custom':
                document.getElementById('date_picker')._flatpickr.clear();
                document.getElementById('start_date').value = '';
                document.getElementById('end_date').value = '';
                return;
        }
        
        const fp = document.getElementById('date_picker')._flatpickr;
        // Berikan array string tanggal untuk memastikan mode range terdeteksi sempurna
        const startStr = fp.formatDate(start, "Y-m-d");
        const endStr = fp.formatDate(end, "Y-m-d");
        
        fp.setDate([startStr, endStr], true);
        
        // Update field tersembunyi
        document.getElementById('start_date').value = startStr;
        document.getElementById('end_date').value = endStr;
    }

    function downloadReport(start, end) {
        let url = `{{ route('admin.report.index') }}?start_date=${start}&end_date=${end}&format=pdf&action=download`;
        window.open(url, '_blank');
    }
</script>
@endsection