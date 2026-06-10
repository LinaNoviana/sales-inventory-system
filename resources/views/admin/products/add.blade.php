@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">Add Product</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="/admin" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/admin/products" class="text-muted text-decoration-none">Ecommerce</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Product</li>
        </ol>
    </nav>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-3 border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-center mb-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <strong>Please fix the following errors:</strong>
        </div>
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        
        <div class="col-lg-8">
            <div class="card-white">
                <h5 class="fw-bold mb-4">General Information</h5>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Product Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-lg custom-input" placeholder="Enter product name (e.g. Sumatra Mandeling)" value="{{ old('name') }}" required>
                    <div class="form-text small text-muted">Do not exceed 100 characters when entering the product name.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Description <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control custom-input" rows="6" placeholder="Describe your coffee profile, tasting notes, origin, etc..." required>{{ old('description') }}</textarea>
                </div>

                <h6 class="fw-bold text-dark mt-4 mb-3 pb-2 border-bottom">Variant Configuration</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="bg-light text-center">
                            <tr>
                                <th style="width: 25%;" class="small text-muted text-uppercase fw-bold ps-3">Variant</th>
                                <th style="width: 25%;" class="small text-muted text-uppercase fw-bold">Price (Rp)</th>
                                <th style="width: 25%;" class="small text-muted text-uppercase fw-bold">Stock (kg)</th>
                                <th style="width: 25%;" class="small text-muted text-uppercase fw-bold">Expired Date</th>
                            </tr>
                        </thead>
                        <tbody id="variant-table-body">
                            <tr id="row-empty">
                                <td colspan="4" class="text-center text-muted py-4 small">
                                    <i class="bi bi-arrow-right-circle me-2"></i> 
                                    Please select available variants from the right sidebar.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>


            </div>
        </div>

        <div class="col-lg-4">
            
            <div class="card-white mb-4">
                <h5 class="fw-bold mb-4">Upload Images</h5>
                
                <div class="upload-area text-center p-4 mb-3" style="cursor: pointer; border: 2px dashed #ddd; border-radius: 8px;">
                    <i class="bi bi-cloud-arrow-up text-accent fs-1 mb-3" style="color: #FFA500;"></i>
                    <p class="mb-1 fw-bold text-dark">Drop your images here or click to browse (Max 5 images)</p>
                    <small class="text-muted">Supports: JPG, PNG, WEBP</small>
                    <input type="file" class="file-input-hidden" style="display: none;" name="imageUpload[]" accept="image/*" multiple onchange="previewImages(event)">
                </div>

                <div id="imagePreviewContainer" class="d-flex gap-2 flex-wrap">
                    <!-- Image previews will be added here -->
                </div>
            </div>

            <div class="card-white mb-4">
                <h5 class="fw-bold mb-3">Product Variants</h5>
                <p class="small text-muted mb-3">Select which options are available for this product.</p>
                
                <h6 class="fs-6 fw-bold mb-2">Select Type</h6>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <input type="checkbox" class="btn-check variant-type-cb" id="var-bean" value="Whole Bean" autocomplete="off" {{ is_array(old('variant_types')) && in_array('Whole Bean', old('variant_types')) ? 'checked' : '' }} name="variant_types[]">
                    <label class="btn btn-outline-custom" for="var-bean">Whole Bean</label>

                    <input type="checkbox" class="btn-check variant-type-cb" id="var-ground" value="Ground" autocomplete="off" {{ is_array(old('variant_types')) && in_array('Ground', old('variant_types')) ? 'checked' : '' }} name="variant_types[]">
                    <label class="btn btn-outline-custom" for="var-ground">Ground</label>
                </div>

                <h6 class="fs-6 fw-bold mb-2 mt-4">Select Size</h6>
                <div class="d-flex flex-wrap gap-2">
                    <input type="checkbox" class="btn-check variant-size-cb" id="size-250g" value="250gr" autocomplete="off" {{ is_array(old('variant_sizes')) && in_array('250gr', old('variant_sizes')) ? 'checked' : '' }} name="variant_sizes[]">
                    <label class="btn btn-outline-custom" for="size-250g">250gr</label>

                    <input type="checkbox" class="btn-check variant-size-cb" id="size-1kg" value="1kg" autocomplete="off" {{ is_array(old('variant_sizes')) && in_array('1kg', old('variant_sizes')) ? 'checked' : '' }} name="variant_sizes[]">
                    <label class="btn btn-outline-custom" for="size-1kg">1kg</label>
                    
                    <input type="checkbox" class="btn-check variant-size-cb" id="size-5kg" value="5kg" autocomplete="off" {{ is_array(old('variant_sizes')) && in_array('5kg', old('variant_sizes')) ? 'checked' : '' }} name="variant_sizes[]">
                    <label class="btn btn-outline-custom" for="size-5kg">5kg</label>

                    <input type="checkbox" class="btn-check variant-size-cb" id="size-10kg" value="10kg" autocomplete="off" {{ is_array(old('variant_sizes')) && in_array('10kg', old('variant_sizes')) ? 'checked' : '' }} name="variant_sizes[]">
                    <label class="btn btn-outline-custom" for="size-10kg">10kg</label>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary py-2 fw-bold" style="background-color: #FFA500; border: none;">Add Product</button>
            </div>

        </div>
    </div>
</form>

<style>
    .btn-outline-custom {
        border: 1px solid #dee2e6;
        color: #495057;
        background-color: white;
        font-weight: 600;
        padding: 0.375rem 1rem;
        border-radius: 0.5rem; 
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-outline-custom:hover {
        background-color: #f8f9fa;
        border-color: #cdd4da;
        color: #212529;
    }

    /* Saat dicentang jadi Oranye */
    .btn-check:checked + .btn-outline-custom {
        background-color: #FFA500; 
        color: white;
        border-color: #FFA500;
    }
</style>

@endsection

@section('scripts')
<script>
    // 1. Script Upload Image
    const uploadArea = document.querySelector('.upload-area');
    uploadArea.addEventListener('click', () => {
        document.querySelector('.file-input-hidden').click();
    });

    // Multiple image preview functionality
    let selectedFiles = []; // Store currently selected files
    
    function previewImages(event) {
        const files = event.target.files;
        const previewContainer = document.getElementById('imagePreviewContainer');
        
        // Add new files to existing selection
        selectedFiles = [...selectedFiles, ...Array.from(files)];
        
        // Limit to 5 images
        if (selectedFiles.length > 5) {
            alert('Maximum 5 images allowed');
            // Reset to original selection
            event.target.files = createFileList(selectedFiles.slice(0, 5));
            return;
        }
        
        // Clear previous previews
        previewContainer.innerHTML = '';
        
        // Create preview for each file
        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'position-relative';
                previewDiv.style.width = '60px';
                previewDiv.style.height = '60px';
                
                previewDiv.innerHTML = `
                    <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    <button type="button" onclick="removeImagePreview(${index})" class="position-absolute top-0 start-100 translate-middle rounded-circle" style="font-size: 12px; width: 20px; height: 20px; line-height: 14px; color: black; background: transparent; border: 1px solid white;">×</button>
                `;
                
                previewContainer.appendChild(previewDiv);
            };
            reader.readAsDataURL(file);
        });
        
        // Update file input with all files
        updateFileInput();
    }

    // Function to remove image preview
    function removeImagePreview(index) {
        // Remove from array
        selectedFiles.splice(index, 1);
        
        // Update file input and previews
        updateFileInput();
        refreshPreviews();
    }
    
    // Function to update file input
    function updateFileInput() {
        const fileInput = document.querySelector('.file-input-hidden');
        const dt = new DataTransfer();
        
        // Add all selected files to data transfer
        selectedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }
    
    // Function to refresh all previews
    function refreshPreviews() {
        const previewContainer = document.getElementById('imagePreviewContainer');
        previewContainer.innerHTML = '';
        
        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'position-relative';
                previewDiv.style.width = '60px';
                previewDiv.style.height = '60px';
                
                previewDiv.innerHTML = `
                    <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    <button type="button" onclick="removeImagePreview(${index})" class="position-absolute top-0 start-100 translate-middle rounded-circle" style="font-size: 12px; width: 20px; height: 20px; line-height: 14px; color: black; background: transparent; border: 1px solid white;">×</button>
                `;
                
                previewContainer.appendChild(previewDiv);
            };
            reader.readAsDataURL(file);
        });
    }

    // 2. Script Show/Hide Variant Rows
    document.addEventListener('DOMContentLoaded', function() {
        const typeChecks = document.querySelectorAll('.variant-type-cb');
        const sizeChecks = document.querySelectorAll('.variant-size-cb');
        const tbody = document.getElementById('variant-table-body');
        const rowEmpty = document.getElementById('row-empty');

        function generateRows() {
            let selectedTypes = Array.from(typeChecks).filter(cb => cb.checked).map(cb => cb.value);
            let selectedSizes = Array.from(sizeChecks).filter(cb => cb.checked).map(cb => cb.value);
            
            // Backup existing input values to prevent losing data when toggling options
            let existingData = @json(old('variants') ?? (object)[]);
            
            // If we are currently on the page and just toggling, use the current values as priority
            document.querySelectorAll('.variant-generated-row input').forEach(input => {
                if(input.name) {
                    // Extract keys from name variants[Type][prices][Size] or variants[Type][stock]
                    let matches = input.name.match(/variants\[([^\]]+)\]\[([^\]]+)\](?:\[([^\]]+)\])?/);
                    if (matches) {
                        let type = matches[1];
                        let key = matches[2];
                        let size = matches[3];
                        
                        if (!existingData[type]) existingData[type] = {};
                        if (size) {
                            if (!existingData[type][key]) existingData[type][key] = {};
                            existingData[type][key][size] = input.value;
                        } else {
                            existingData[type][key] = input.value;
                        }
                    }
                }
            });

            // Clear previously generated rows
            document.querySelectorAll('.variant-generated-row').forEach(row => row.remove());

            if (selectedTypes.length === 0 || selectedSizes.length === 0) {
                rowEmpty.style.display = 'table-row';
                return;
            }

            rowEmpty.style.display = 'none';

            selectedTypes.forEach(type => {
                let firstSize = true;
                selectedSizes.forEach(size => {
                    let tr = document.createElement('tr');
                    tr.className = 'variant-generated-row';
                    
                    let namePrice = `variants[${type}][prices][${size}]`;
                    let valPrice = (existingData[type] && existingData[type]['prices']) ? existingData[type]['prices'][size] || '' : '';

                    let html = `
                        <td class="fw-bold bg-light ps-3">${type} - ${size}</td>
                        <td>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted">Rp</span>
                                <input type="number" name="${namePrice}" class="form-control border-start-0" placeholder="0" value="${valPrice}" required min="0">
                            </div>
                        </td>
                    `;
                    
                    if (firstSize) {
                        let nameStock = `variants[${type}][stock]`;
                        let nameDate = `variants[${type}][expired_date]`;
                        let valStock = existingData[type] ? existingData[type]['stock'] || '' : '';
                        let valDate = existingData[type] ? existingData[type]['expired_date'] || '' : '';
                        let rowSpan = selectedSizes.length;

                        html += `
                            <td rowspan="${rowSpan}" class="align-middle border-start">
                                <div class="input-group input-group-sm">
                                    <input type="number" name="${nameStock}" class="form-control border-end-0" placeholder="0" value="${valStock}" required min="0">
                                    <span class="input-group-text bg-white border-start-0 text-muted">kg</span>
                                </div>
                            </td>
                            <td rowspan="${rowSpan}" class="align-middle">
                                <input type="date" name="${nameDate}" class="form-control form-control-sm" value="${valDate}">
                            </td>
                        `;
                        firstSize = false;
                    }

                    tr.innerHTML = html;
                    tbody.appendChild(tr);

                    // Re-apply minimum date limits for generated inputs
                    const dateInput = tr.querySelector('input[type="date"]');
                    if (dateInput) {
                        const minDate = new Date();
                        minDate.setDate(minDate.getDate() + 14);
                        dateInput.setAttribute('min', minDate.toISOString().split('T')[0]);
                        dateInput.addEventListener('click', function() {
                            if(typeof this.showPicker === 'function') {
                                this.showPicker();
                            }
                        });
                    }
                });
            });
        }

        typeChecks.forEach(cb => cb.addEventListener('change', generateRows));
        sizeChecks.forEach(cb => cb.addEventListener('change', generateRows));

        // Initial generation if old values exist
        if (Array.from(typeChecks).some(cb => cb.checked) && Array.from(sizeChecks).some(cb => cb.checked)) {
            generateRows();
        }
    });

    // 3. Script Date Input UX (Min 14 days, open calendar on click)
    document.addEventListener('DOMContentLoaded', function() {
        const dateInputs = document.querySelectorAll('input[type="date"]');
        
        // Calculate date 14 days from now
        const minDate = new Date();
        minDate.setDate(minDate.getDate() + 14);
        const minDateString = minDate.toISOString().split('T')[0];

        dateInputs.forEach(input => {
            // Set minimum date
            input.setAttribute('min', minDateString);

            // Open calendar picker on click (supported in most modern browsers)
            input.addEventListener('click', function() {
                if(typeof this.showPicker === 'function') {
                    this.showPicker();
                }
            });
        });
    });
</script>
@endsection