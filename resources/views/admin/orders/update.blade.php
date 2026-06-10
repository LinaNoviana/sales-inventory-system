@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">Update Delivery #{{ $order->order_id }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-lg-8">
        
        <div class="card-white p-4 mb-4" style="border-left: 4px solid var(--accent);">
            <h5 class="fw-bold mb-4">Update Delivery Status</h5>
            
            <form action="{{ route('admin.orders.delivery.update', $order->order_id) }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select custom-input text-black shadow-none" id="delivery-status" required>
                            <option value="" selected disabled>Select Status</option>
                            @php
                                // 'Order Placed' is removed as it's handled automatically by the system
                                $statuses = ['Processing', 'Shipped', 'Delivered', 'Cancelled'];
                                $currentStatus = strtolower($order->status);
                                // Fetch all statuses already present in the delivery history
                                $existingStatuses = $order->deliveries->pluck('delivery_status')->map(fn($s) => strtolower($s))->toArray();
                            @endphp
                            @foreach($statuses as $status)
                                @php
                                    $sLower = strtolower($status);
                                    $isCurrent = ($sLower === $currentStatus);
                                    $isAlreadyDone = in_array($sLower, $existingStatuses);
                                    
                                    // Disable if it's the current status OR if it's already in the history (except for Cancelled which might be a final state)
                                    $isDisabled = $isCurrent || ($isAlreadyDone && $sLower !== 'cancelled');
                                @endphp
                                <option value="{{ $status }}" {{ $isDisabled ? 'disabled style="background:#f8f9fa; color:#adb5bd;"' : '' }}>
                                    {{ $status }} 
                                    @if($isCurrent)
                                        (Current)
                                    @elseif($isAlreadyDone)
                                        (Completed)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text text-muted mt-1" id="cancelWarning" style="display:none;">
                            ⚠️ If changed to <b>Cancelled</b>, batch stock will be automatically restored.
                        </div>
                    </div>
                    
                    <div class="col-md-6" id="typeSection" style="display: none;">
                        <label class="form-label small fw-bold">Shipping Service <span class="text-danger">*</span></label>
                        <select name="type" class="form-select custom-input text-black shadow-none @error('type') is-invalid @enderror" id="delivery-type">
                            <option value="" selected disabled>Select Shipping Service</option>
                            <option value="JNE" {{ old('type') == 'JNE' ? 'selected' : '' }}>JNE</option>
                            <option value="J&T" {{ old('type') == 'J&T' ? 'selected' : '' }}>J&T</option>
                            <option value="Shopee Express" {{ old('type') == 'Shopee Express' ? 'selected' : '' }}>Shopee Express</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback fw-bold d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12" id="resiSection" style="display: none;">
                        <label class="form-label small fw-bold">Tracking Number <span class="text-danger">*</span></label>
                        <input type="text" name="resi" id="delivery-resi" class="form-control custom-input text-black shadow-none @error('resi') is-invalid @enderror" placeholder="e.g. JP0123456789" value="{{ old('resi') }}">
                        @error('resi')
                            <div class="invalid-feedback fw-bold d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Note (Optional)</label>
                        <textarea name="note" class="form-control custom-input text-black shadow-none" id="delivery-note" rows="2" placeholder="Add delivery note..."></textarea>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary fw-bold px-4" style="background: var(--accent); border:none;">
                            <i class="bi bi-envelope-paper me-2"></i> Update & Notify Customer
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-white p-4 mb-4">
            <h6 class="fw-bold mb-4">Current Delivery Info</h6>
            
            @php
                $allDeliveries = $order->deliveries()->orderBy('delivery_created_at', 'desc')->get();
            @endphp

            @if($allDeliveries->isNotEmpty())
            <div class="timeline-wrapper">
                @foreach($allDeliveries as $index => $delivery)
                    @php
                        $iconClass = match(strtolower($delivery->status)) {
                            'order placed' => 'bg-info text-white',
                            'processing' => 'bg-warning text-dark',
                            'shipped' => 'bg-primary text-white',
                            'delivered' => 'bg-success text-white',
                            'cancelled' => 'bg-danger text-white',
                            default => 'bg-secondary text-white'
                        };
                        $iconName = match(strtolower($delivery->status)) {
                            'order placed' => 'bi-bag-check',
                            'processing' => 'bi-box-seam',
                            'shipped' => 'bi-truck',
                            'delivered' => 'bi-check2-circle',
                            'cancelled' => 'bi-x-circle',
                            default => 'bi-geo-alt'
                        };
                    @endphp
                    <div class="timeline-item {{ $index < count($allDeliveries) - 1 ? 'pb-4' : '' }}" style="position: relative; border-left: 2px solid #eef2f7; padding-left: 30px; margin-left: 10px;">
                        <div class="timeline-icon {{ $iconClass }}" style="position: absolute; left: -16px; top: 0; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; z-index: 2;">
                            <i class="bi {{ $iconName }}"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1 fw-bold text-dark">{{ $delivery->status }}</h6>
                            @if(strtolower($delivery->delivery_status) === 'shipped')
                                <p class="mb-0 text-muted small fw-bold">🚚 Shipping Service: {{ $delivery->type }}</p>
                            @else
                                <p class="mb-0 text-muted small fw-bold">📍 {{ $delivery->type }}</p>
                            @endif
                            @if($delivery->delivery_resi)
                                <p class="mb-0 text-dark small fw-bold mt-1">
                                    📦 Tracking Number: <span class="badge bg-light text-dark border fw-bold font-monospace" style="font-size: 0.8rem; letter-spacing: 0.5px;">{{ $delivery->delivery_resi }}</span>
                                    @if($delivery->tracking_url)
                                        <a href="{{ $delivery->tracking_url }}" target="_blank" class="btn btn-xs btn-outline-primary ms-2 py-0 px-2 fw-bold" style="font-size: 0.7rem; border-radius: 4px; text-decoration: none;">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Track
                                        </a>
                                    @endif
                                </p>
                            @endif
                            @if($delivery->note)
                                <p class="mb-1 text-muted small mt-1 fst-italic">"{{ $delivery->note }}"</p>
                            @endif
                            <small class="text-muted-light" style="font-size: 0.75rem;">
                                {{ $delivery->delivery_created_at ? \Carbon\Carbon::parse($delivery->delivery_created_at)->format('d M Y, h:i A') : '-' }}
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>
            @else
                <p class="text-muted small fst-italic">No delivery info yet.</p>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-white p-4 mb-4">
            <h6 class="fw-bold mb-3">Customer Details</h6>
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <i class="bi bi-person text-muted"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-dark fw-bold">{{ $order->customer->name ?? '-' }}</h6>
                    <small class="text-muted" id="customer-email">{{ $order->customer->email ?? '-' }}</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <i class="bi bi-telephone text-muted"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-dark fw-bold">{{ $order->customer->phone_code ? '+' . ltrim($order->customer->phone_code, '+') : '' }}{{ $order->customer->phone ?? '-' }}</h6>
                    <small class="text-muted">Phone Number</small>
                </div>
            </div>
        </div>

        <div class="card-white p-4">
            <h6 class="fw-bold mb-3">Shipping Address</h6>
            <p class="text-muted small text-dark mb-0">
                {!! nl2br(e($order->customer->address ?? '-')) !!}
            </p>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<style>
    .text-black { color: #000 !important; }
    .form-control:focus, .form-select:focus { 
        border-color: var(--accent); 
        box-shadow: 0 0 0 0.2rem rgba(255,165,0,0.25); 
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('delivery-status');
        const warning = document.getElementById('cancelWarning');
        const typeSection = document.getElementById('typeSection');
        const typeInput = document.getElementById('delivery-type');
        const resiSection = document.getElementById('resiSection');
        const resiInput = document.getElementById('delivery-resi');

        function toggleElements() {
            if (statusSelect.value === 'Cancelled') {
                warning.style.display = 'block';
            } else {
                warning.style.display = 'none';
            }

            if (statusSelect.value === 'Shipped') {
                typeSection.style.display = 'block';
                typeInput.setAttribute('required', 'required');
                resiSection.style.display = 'block';
                resiInput.setAttribute('required', 'required');
            } else {
                typeSection.style.display = 'none';
                typeInput.removeAttribute('required');
                resiSection.style.display = 'none';
                resiInput.removeAttribute('required');
            }
        }

        statusSelect.addEventListener('change', toggleElements);

        toggleElements();
    });
</script>
@endsection