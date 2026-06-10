@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">Edit Product</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}" class="text-muted text-decoration-none">Ecommerce</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}" class="text-muted text-decoration-none">Product List</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Product</li>
        </ol>
    </nav>
</div>

<form action="{{ route('admin.products.update', $product->product_id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT') 
    
    <div class="row g-4">
        
        <div class="col-lg-8">
            <div class="card-white">
                <h5 class="fw-bold mb-4">General Information</h5>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Product Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-lg custom-input" value="{{ $product->name }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Description <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control custom-input" rows="6" required>{{ $product->description }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Product ID</label>
                    <input type="text" name="product_id" class="form-control custom-input" value="{{ $product->product_id }}" readonly>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold small">Total Stock (Grams) <span class="text-danger">*</span></label>
                        <input type="number" name="qty" class="form-control form-control-lg custom-input" value="{{ $product->qty }}" readonly>
                        <div class="form-text text-danger small">Current Status: {{ $product->qty > 0 ? 'In Stock' : 'Out of Stock' }}</div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mt-4 mb-3 pb-2 border-bottom">Variant Prices</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="bg-light text-center">
                            <tr>
                                <th style="width: 50%;" class="small text-muted text-uppercase fw-bold ps-3">Size</th>
                                <th style="width: 50%;" class="small text-muted text-uppercase fw-bold">Price (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(is_array($product->variant_prices) && count($product->variant_prices) > 0)
                                @foreach($product->variant_prices as $size => $price)
                                <tr>
                                    <td class="fw-bold bg-light ps-3 text-center">{{ $product->variant }} - {{ $size }}</td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0 text-muted">Rp</span>
                                            <input type="number" name="variant_prices[{{ $size }}]" class="form-control border-start-0" value="{{ $price }}" required min="0">
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4 small">No variant sizes defined.</td>
                                </tr>
                            @endif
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
                    @php($gallery = $product->images && count($product->images) > 0 ? $product->images : ($product->img ? [$product->img] : []))
                    @foreach($gallery as $index => $img)
                        <div class="position-relative existing-image" data-path="{{ $img }}" style="width: 60px; height: 60px;">
                            <img src="{{ asset($img) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                            <button type="button" onclick="removeExistingImage(this, '{{ $img }}')" class="position-absolute top-0 start-100 translate-middle rounded-circle" style="font-size: 12px; width: 20px; height: 20px; line-height: 14px; color: black; background: transparent; border: 1px solid white;">×</button>
                        </div>
                    @endforeach
                </div>
                
                <div id="removedImagesContainer"></div>
            </div>

            <div class="card-white mb-4">
                <h5 class="fw-bold mb-3">Product Variants</h5>
                <div class="d-flex flex-wrap gap-2">
                    <input type="checkbox" class="btn-check" id="var-bean" autocomplete="off" {{ $product->variant === 'Whole Bean' ? 'checked' : '' }} disabled>
                    <label class="btn btn-outline-custom" for="var-bean">Whole Bean</label>

                    <input type="checkbox" class="btn-check" id="var-ground" autocomplete="off" {{ $product->variant === 'Ground' ? 'checked' : '' }} disabled>
                    <label class="btn btn-outline-custom" for="var-ground">Ground</label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background-color: var(--accent); border: none;">Update Product</button>
                <a href="/admin/products" class="btn btn-outline-secondary w-100 py-2 fw-bold">Cancel</a>
            </div>

        </div>
    </div>
</form>

@endsection

@section('scripts')
<style>
    .btn-outline-custom {
        border: 1px solid #dee2e6;
        color: #495057;
        background-color: white;
        font-weight: 600;
        padding: 0.375rem 1rem;
        border-radius: 0.5rem; 
    }
</style>
<script>
    const uploadArea = document.querySelector('.upload-area');
    uploadArea.addEventListener('click', () => {
        document.querySelector('.file-input-hidden').click();
    });

    let selectedFiles = []; 
    let existingImagesCount = document.querySelectorAll('.existing-image').length;
    
    function removeExistingImage(btn, path) {
        // Add hidden input for removed image
        const container = document.getElementById('removedImagesContainer');
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'removed_images[]';
        input.value = path;
        container.appendChild(input);

        // Remove the visual element
        btn.closest('.existing-image').remove();
        existingImagesCount--;
    }

    function previewImages(event) {
        const files = event.target.files;
        const newSelectedFiles = Array.from(files);
        
        if (existingImagesCount + selectedFiles.length + newSelectedFiles.length > 5) {
            alert('Maximum 5 images allowed in total');
            event.target.value = ''; // Reset current selection
            updateFileInput();
            return;
        }
        
        selectedFiles = [...selectedFiles, ...newSelectedFiles];
        refreshPreviews();
        updateFileInput();
    }

    function removeNewImagePreview(index) {
        selectedFiles.splice(index, 1);
        updateFileInput();
        refreshPreviews();
    }
    
    function updateFileInput() {
        const fileInput = document.querySelector('.file-input-hidden');
        const dt = new DataTransfer();
        selectedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }
    
    function refreshPreviews() {
        // Remove only new previews, keep existing ones
        const container = document.getElementById('imagePreviewContainer');
        const newPreviews = container.querySelectorAll('.new-image-preview');
        newPreviews.forEach(el => el.remove());
        
        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'position-relative new-image-preview';
                previewDiv.style.width = '70px';
                previewDiv.style.height = '70px';
                
                previewDiv.innerHTML = `
                    <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    <button type="button" onclick="removeNewImagePreview(${index})" class="position-absolute top-0 start-100 translate-middle rounded-circle" style="font-size: 12px; width: 20px; height: 20px; line-height: 14px; color: black; background: transparent; border: 1px solid white;">×</button>
                `;
                
                container.appendChild(previewDiv);
            };
            reader.readAsDataURL(file);
        });
    }
</script>
@endsection