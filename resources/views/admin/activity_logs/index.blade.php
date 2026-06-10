@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">Activity Log</h4>
    <div>
        <form action="{{ route('admin.activity-logs.index') }}" method="GET" class="d-flex gap-2">
            <select name="month" class="form-select form-select-sm border-0 shadow-sm" onchange="this.form.submit()">
                <option value="all">All Months</option>
                @for ($m = 1; $m <= 12; $m++)
                    @php
                        $isDisabled = (request('year') == $currentYear || !request('year')) && $m > $currentMonth;
                    @endphp
                    <option value="{{ sprintf('%02d', $m) }}" {{ request('month') == sprintf('%02d', $m) ? 'selected' : '' }} {{ $isDisabled ? 'disabled' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>
            <select name="year" class="form-select form-select-sm border-0 shadow-sm" onchange="this.form.submit()">
                <option value="all">All Years</option>
                @for ($y = $currentYear; $y >= $currentYear - 3; $y--)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <select name="type" class="form-select form-select-sm border-0 shadow-sm" style="min-width: 125px;" onchange="this.form.submit()">
                <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>All Activities</option>
                <option value="Product" {{ request('type') == 'Product' ? 'selected' : '' }}>Products Only</option>
                <option value="Order" {{ request('type') == 'Order' ? 'selected' : '' }}>Orders Only</option>
                <option value="Customer" {{ request('type') == 'Customer' ? 'selected' : '' }}>Customers Only</option>
                <option value="Report" {{ request('type') == 'Report' ? 'selected' : '' }}>Reports Only</option>
            </select>
            <button type="submit" name="export" value="pdf" class="btn btn-sm btn-outline-danger shadow-sm text-nowrap">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </button>
        </form>
    </div>
</div>
<div class="card-white p-0">

    <div class="table-responsive">
        <table class="table table-custom-header align-middle mb-0">
            <thead class="text-center">
                <tr>
                    <th width="10%">ID</th>
                    <th width="15%">Date & Time</th>
                    <th width="15%">ID Target</th>
                    <th width="10%">Module</th>
                    <th width="15%">Action</th>
                    <th width="35%">Description</th>
                </tr>
            </thead>
            <tbody id="auto-update-tbody">
                @forelse($logs as $log)
                    <tr class="text-center">
                        <td class="fw-bold">{{ $log->record_id }}</td>
                        <td>
                            <span class="fw-semibold text-dark d-block" style="font-size: 0.85rem;">{{ $log->logs_created_at->format('d M Y') }}</span>
                            <span class="text-muted d-block small">{{ $log->logs_created_at->format('H:i:s') }}</span>
                        </td>

                        <td class="text-muted fw-bold">
                            {{ $log->custom_id }}
                        </td>
                        <td class="fw-bold text-uppercase" style="font-size: 0.75rem;">
                            @if($log->logs_model_type === 'Employee' && str_contains(strtolower($log->logs_description), 'business user'))
                                CUSTOMER
                            @else
                                {{ $log->logs_model_type }}
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeColor = match($log->logs_action_type) {
                                    'created' => 'success',
                                    'updated' => 'primary',
                                    'deleted' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $badgeColor }}-subtle text-{{ $badgeColor }} rounded-pill px-3 py-2 text-capitalize" style="font-size: 0.7rem;">
                                <i class="bi bi-circle-fill small me-1" style="font-size: 0.4rem;"></i> {{ $log->logs_action_type }}
                            </span>
                        </td>
                        <td class="text-start small">
                            <div class="text-dark" style="line-height: 1.4;">{{ $log->logs_description }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No activity logs found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 d-flex flex-wrap justify-content-between align-items-center border-top border-light gap-2">
        <span class="text-muted small">
            Showing {{ $logs->firstItem() ?? 0 }} to {{ $logs->lastItem() ?? 0 }} of {{ $logs->total() }} entries
        </span>
        <nav>
            {{ $logs->appends(request()->query())->links('pagination::bootstrap-4') }}
        </nav>
    </div>
</div>

@endsection

@section('scripts')
<script>
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh(['#auto-update-tbody'], 15000);
    }
</script>
@endsection
