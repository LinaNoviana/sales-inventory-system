@extends('layouts.sales')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Add New Lead</h4>
        <small class="text-muted">Register a new potential customer.</small>
    </div>
    <a href="{{ route('sales.customers.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-bold" style="border-radius: 8px;">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4">
                
                @if($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4 border-0">
                        <ul class="mb-0 small fw-bold">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('sales.customers.store') }}" method="POST" enctype="multipart/form-data" id="leadForm">
                    @csrf
                    
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">1. Basic Information</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Company Name or Person Name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Customer Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="customer_type" id="custType" onchange="toggleNpwp()" required>
                                <option value="" selected disabled>-- Select Type --</option>
                                <option value="personal">Personal</option>
                                <option value="business">Business</option>
                            </select>
                        </div>
                        
                        <div class="col-12" id="npwpContainer" style="display: none;">
                            <div class="p-3 bg-light rounded-3 border border-dashed">
                                <label class="form-label small fw-bold text-dark mb-1">Company Tax Document (NPWP) <span class="text-danger">*</span></label>
                                <p class="text-muted small mb-2">Required for Business customers.</p>
                                <input type="file" name="npwp_document" class="form-control" id="npwpFile" accept=".pdf,.jpg,.png">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Phone / WhatsApp <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <button class="btn btn-outline-secondary dropdown-toggle bg-light text-dark fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="btnCountryCode" style="min-width: 80px;">
                                    +62
                                </button>
                                
                                <input type="hidden" name="country_code" id="countryCodeInput" value="+62">
                                <ul class="dropdown-menu shadow-sm" style="max-height: 250px; overflow-y: auto;">
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+62')">Indonesia +62</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+60')">Malaysia +60</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+65')">Singapore +65</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+66')">Thailand +66</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+63')">Philippines +63</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+84')">Vietnam +84</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+673')">Brunei +673</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+95')">Myanmar +95</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+855')">Cambodia +855</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="setCountryCode('+856')">Laos +856</a></li>
                                </ul>

                                <input type="number" name="phone_number" class="form-control" placeholder="81234567890" required>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">2. Address & Location</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Country <span class="text-danger">*</span></label>
                            <input type="text" name="country" class="form-control" placeholder="e.g. Indonesia, Singapore" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">City / State <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control" placeholder="e.g. Jakarta" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Full Address <span class="text-danger">*</span></label>
                            <textarea name="full_address" class="form-control" rows="3" placeholder="Street name, building, unit number..." required></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3">
                        <button type="button" class="btn btn-light text-muted fw-bold px-4" onclick="history.back()">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4">
                            <i class="bi bi-save me-1"></i> Save New Lead
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Update tombol kode negara saat item dropdown diklik
    function setCountryCode(code) {
        document.getElementById('btnCountryCode').innerText = code;
        document.getElementById('countryCodeInput').value = code;
    }

    // Toggle upload NPWP
    function toggleNpwp() {
        const type = document.getElementById('custType').value;
        const container = document.getElementById('npwpContainer');
        const fileInput = document.getElementById('npwpFile');

        if (type === 'business') {
            container.style.display = 'block';
            fileInput.setAttribute('required', 'required'); 
        } else {
            container.style.display = 'none';
            fileInput.removeAttribute('required'); 
            fileInput.value = ''; 
        }
    }
</script>
@endsection