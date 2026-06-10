@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">System Settings</h3>
        <small class="text-muted">Manage global configuration for the application.</small>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body p-4">
                
                <h6 class="fw-bold text-dark mb-4 pb-2 border-bottom">
                    <i class="bi bi-receipt-cutoff me-2 text-primary"></i> Tax Configuration
                </h6>

                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center rounded-3 mb-4 border-0 bg-success-subtle text-success fw-bold" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase ls-1">Tax Name</label>
                        <input type="text" name="tax_name" 
                               class="form-control form-control-lg fw-bold text-muted bg-light" 
                               value="Goods and Services Tax (GST)" readonly>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase ls-1">Current Tax Rate (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.1" name="tax_rate" 
                                   class="form-control form-control-lg fw-bold text-primary bg-light" 
                                   style="font-size: 2rem;"
                                   value="{{ $currentTax }}" required>
                            <span class="input-group-text bg-light border-start-0 text-muted fw-bold">%</span>
                        </div>
                        <div class="form-text mt-2 text-muted small">
                            <i class="bi bi-info-circle-fill me-1 text-info"></i>
                            Changes will apply to all <strong>NEW</strong> orders. Existing orders will keep their historical tax rate.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm" style="border-radius: 10px;">
                            <i class="bi bi-save me-2"></i> Save Changes
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-primary text-white" style="border-radius: 16px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Tax Policy Info</h5>
                <p class="small opacity-75 mb-4">
                    The {{ $taxName }} rate is regulated by the government. Ensure this value is updated immediately when new regulations are effective.
                </p>
                
                <div class="bg-white bg-opacity-10 p-3 rounded-3 mb-3">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi bi-clock-history me-2"></i>
                        <span class="small fw-bold">Last Updated</span>
                    </div>
                    <span class="h6 mb-0">{{ date('d M Y') }}</span>
                </div>

                <div class="bg-white bg-opacity-10 p-3 rounded-3">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi bi-shield-check me-2"></i>
                        <span class="small fw-bold">System Status</span>
                    </div>
                    <span class="h6 mb-0">Active & Calculating</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 1px; }
    .bg-success-subtle { background-color: #d1e7dd !important; }
</style>

@endsection