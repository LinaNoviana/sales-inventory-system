@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark-heading mb-1">Order Payments</h4>
        <small class="text-muted">Manage invoices, payment proofs, and verification.</small>
    </div>
    
    <div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card-white p-0">
    
    <div class="p-4 border-bottom border-light">
        <form action="{{ route('admin.orders.payment') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
            <div class="table-search-bar">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Order ID..." style="width: 250px;">
            </div>

            <select name="payment_status" class="form-select border-0 bg-light text-black" style="width: 150px; border-radius: 8px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="canceled" {{ request('payment_status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
            </select>

            <select name="type" class="form-select border-0 bg-light text-black" style="width: 150px; border-radius: 8px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">All Types</option>
                <option value="personal" {{ request('type') == 'personal' ? 'selected' : '' }}>Personal</option>
                <option value="business" {{ request('type') == 'business' ? 'selected' : '' }}>Business</option>
            </select>

            @if(request('search') || request('payment_status') || request('type'))
                <a href="{{ route('admin.orders.payment') }}" class="btn btn-light border-0 bg-light d-flex align-items-center" style="border-radius: 8px; font-size: 0.85rem; color: #dc3545;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-custom-header align-middle mb-0">
            <thead class="text-nowrap text-center">
                <tr>
                    <th>Order ID / Type</th>
                    <th>Source</th>
                    <th>Total Bill</th>
                    <th>Method</th>
                    <th>Proof & Sender</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="auto-update-tbody">

                @forelse($orders as $order)
                    @php
                        $formattedTotal = number_format($order->total, 0, ',', '.');
                        $isOrderCancelled = $order->status === 'cancelled';
                        $isPaid      = ($order->payment->payment_status ?? 'unpaid') === 'paid' && !$isOrderCancelled;
                        $isCancelled = in_array($order->payment->payment_status ?? 'unpaid', ['cancelled', 'canceled']) || $isOrderCancelled;

                        $senderBank  = addslashes($order->payment->payment_sender_bank ?? '');
                        $senderName  = addslashes($order->payment->payment_sender_name ?? '');
                        $proofPath   = ($order->payment->payment_proof ?? null) ? asset('storage/' . $order->payment->payment_proof) : '';
                        $proofName   = ($order->payment->payment_proof ?? null) ? basename($order->payment->payment_proof) : '';
                        
                        // Prepare cleaned WhatsApp-ready phone number
                        $rawPhone = $order->customer?->phone ?? '';
                        $rawCode  = $order->customer?->phone_code ?? '62';
                        $cleanPhone = preg_replace('/\D/', '', $rawPhone);
                        $cleanCode  = preg_replace('/\D/', '', $rawCode) ?: '62';
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = substr($cleanPhone, 1);
                        }
                        $customerPhone = $cleanCode . $cleanPhone;

                        $isBusinessCustomer = $order->customer && $order->customer->type === 'business';
                    @endphp
                    <tr class="text-center align-middle">
                        <td>
                            <div class="fw-bold text-dark small">{{ $order->order_id }}</div>
                            @if($isBusinessCustomer)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill mt-1" style="font-size: 0.6rem;">Business</span>
                            @else
                                <span class="badge bg-light text-secondary border rounded-pill mt-1" style="font-size: 0.6rem;">Personal</span>
                            @endif
                        </td>
                        <td>
                            @if(strtolower($order->order_source ?? $order->source ?? '') == 'sales')
                                @php
                                    $salesName = '';
                                    if ($order->customer && $order->customer->employee_id) {
                                        $salesUser = \App\Models\Employee::find($order->customer->employee_id);
                                        if ($salesUser) {
                                            $salesName = ' - ' . explode(' ', $salesUser->name)[0];
                                        }
                                    }
                                @endphp
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill fw-normal px-2">
                                    <i class="bi bi-person-badge me-1"></i> Sales{{ $salesName }}
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fw-normal px-2">
                                    <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                </span>
                            @endif
                        </td>
                        <td class="fw-bold {{ $isCancelled ? 'text-muted text-decoration-line-through' : 'text-dark' }}">
                            Rp {{ $formattedTotal }}
                        </td>
                        <td class="small text-muted">{{ $order->payment->payment_method ?? '-' }}</td>
                        <td>
                            @if(($order->payment->payment_sender_name ?? null) && ($order->payment->payment_proof ?? null))
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="bi bi-file-earmark-image text-primary me-2"></i>
                                    <div class="small text-dark lh-1 text-start">
                                        <div>a.n {{ $order->payment->payment_sender_name }}</div>
                                        <a href="{{ asset('storage/' . $order->payment->payment_proof) }}" target="_blank" class="text-xs text-decoration-none">View Proof</a>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted small fst-italic">- No Proof -</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeClass = match(true) {
                                    $isOrderCancelled => 'bg-danger-subtle text-danger',
                                    ($order->payment->payment_status ?? 'unpaid') === 'paid'      => 'bg-success-subtle text-success',
                                    ($order->payment->payment_status ?? 'unpaid') === 'canceled'  => 'bg-danger-subtle text-danger',
                                    default => 'bg-warning-subtle text-warning-emphasis',
                                };
                                $badgeLabel = $isOrderCancelled ? 'Cancelled' : ucfirst($order->payment->payment_status ?? 'unpaid');
                            @endphp
                            <span class="badge {{ $badgeClass }} px-3 py-1 rounded-2">{{ $badgeLabel }}</span>
                        </td>
                        <td class="text-center">
                            @if($isPaid)
                                {{-- Paid: read-only Detail button --}}
                                    <button class="btn btn-sm btn-light border text-muted px-3"
                                        onclick="openPaymentModal(
                                            '{{ $order->order_id }}',
                                            '{{ $order->order_id }}',
                                            '{{ addslashes($order->customer->name ?? '') }}',
                                            '{{ $formattedTotal }}',
                                            'paid',
                                            '{{ $senderBank }}',
                                            '{{ $senderName }}',
                                            '{{ $proofPath }}',
                                            '{{ $proofName }}',
                                            true,
                                            '{{ $customerPhone }}'
                                        )">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </button>
                            @elseif($isCancelled)
                                {{-- Cancelled/Refunded: locked --}}
                                <button class="btn btn-sm btn-light border text-muted px-3" disabled>
                                    <i class="bi bi-x-circle me-1"></i> Cancelled
                                </button>
                            @else
                                {{-- Unpaid/Pending: verify button --}}
                                    <button class="btn btn-sm btn-primary fw-bold px-3 shadow-sm"
                                        style="background: var(--accent); border: none;"
                                        onclick="openPaymentModal(
                                            '{{ $order->order_id }}',
                                            '{{ $order->order_id }}',
                                            '{{ addslashes($order->customer->name ?? '') }}',
                                            '{{ $formattedTotal }}',
                                            'unpaid', '', '', '', '', false,
                                            '{{ $customerPhone }}'
                                        )">
                                        <i class="bi bi-pencil-square me-1"></i> Verify
                                    </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No orders found.</td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-top d-flex justify-content-between align-items-center">
        <span class="text-muted small">
            Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} entries
        </span>
        
        <nav>
            {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}
        </nav>
    </div>
</div>

{{-- Modal Update / Detail Payment --}}
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalMainTitle">Update Payment</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-4">
                    <div>
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Order ID</small>
                        <span class="fw-bold text-dark fs-5" id="modalOrderId">#ORD-XXXX</span>
                        <small class="d-block text-primary fw-semibold mt-1" id="modalCustomerName">Customer Name</small>
                    </div>
                    <div class="text-end">
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Total Bill</small>
                        <span class="fw-bold text-dark fs-5" id="modalTotal">Rp 0</span>
                    </div>
                </div>

                {{-- Form dengan enctype untuk support file upload --}}
                <form id="paymentForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted text-uppercase fw-bold">Payment Status <span class="text-danger">*</span></label>
                        <select class="form-select text-black shadow-none" name="payment_status" id="modalStatusSelect" onchange="togglePaymentFields()" required>
                            <option value="" disabled selected>-- Choose New Status --</option>
                            <option value="unpaid">Pending (Unpaid)</option>
                            <option value="paid">Success (Paid)</option>
                            <option value="canceled">Canceled</option>
                        </select>
                    </div>

                    <div id="paymentFieldsWrapper">
                        <div class="row g-2 mb-3">
                            <div class="col-md-5">
                                <div class="form-group mb-3 payment-details">
                                <label class="form-label small text-muted text-uppercase fw-bold">Sender Bank <span class="text-danger">*</span></label>
                                <select class="form-select text-black shadow-none" name="payment_sender_bank" id="modalBank">
                                    <option value="" disabled>-- Choose --</option>
                                    <option value="BCA">BCA</option>
                                    <option value="Mandiri">Mandiri</option>
                                    <option value="BRI">BRI</option>
                                    <option value="BNI">BNI</option>
                                    <option value="BSI">BSI</option>
                                    <option value="Other">Other Bank</option>
                                </select>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group mb-3 payment-details">
                                <label class="form-label small text-muted text-uppercase fw-bold">Account Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-black shadow-none" name="payment_sender_name" id="modalSender" placeholder="e.g. Budi S.">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small text-muted text-uppercase fw-bold">Upload Proof<span class="text-danger">*</span></label>

                            {{-- Input file (mode edit) --}}
                            <input type="file" class="form-control text-black shadow-none" name="payment_proof" id="modalProof" accept=".jpg,.jpeg,.png,.pdf">
                            
                            {{-- Preview (mode read-only: tampil nama file + link) --}}
                            <div class="mt-2" id="proofPreview" style="display:none;">
                                <div class="d-flex align-items-center justify-content-between p-2 border rounded bg-light">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-file-earmark-image text-primary me-2"></i>
                                        <span class="small text-muted fw-bold" id="proofFileName">proof.jpg</span>
                                    </div>
                                    <a id="proofViewLink" href="#" target="_blank" class="small text-primary text-decoration-none">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-3">
                        <label class="form-label small text-muted text-uppercase fw-bold mb-2">Invoice & Billing</label>
                        <div class="d-flex gap-3 w-100">
                            <a id="modalInvoiceBtn" href="#" class="btn btn-outline-primary w-50 btn-sm d-flex align-items-center justify-content-center" style="border-radius: 8px;">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Download Invoice
                            </a>
                            <button type="button" class="btn btn-outline-success w-50 btn-sm d-flex align-items-center justify-content-center" style="border-radius: 8px;" onclick="sendBillWa()">
                                <i class="bi bi-whatsapp me-1"></i> Send Bill
                            </button>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" id="savePaymentBtn" class="btn btn-primary fw-bold w-100 py-2 shadow-sm" style="background: var(--accent); border: none;">
                            <i class="bi bi-check-lg me-2"></i> Save Payment Changes
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .text-black { color: #000 !important; }
    .form-control:focus, .form-select:focus { 
        border-color: #ced4da !important; 
        box-shadow: none !important; 
    }
</style>

@endsection

@section('scripts')
<script>
    let currentOrderPhone = '';
    let currentOrderData = {};

    function openPaymentModal(orderId, orderNumber, customer, total, currentStatus, senderBank = '', senderName = '', proofUrl = '', proofName = '', isReadOnly = false, phoneStr = '') {

        currentOrderPhone = phoneStr || '';
        currentOrderData = {
            orderNumber: orderNumber,
            totalNum: parseInt(total.replace(/\./g, '')) || 0,
            totalStr: total
        };

        document.getElementById('modalOrderId').innerText   = orderNumber; 
        document.getElementById('modalCustomerName').innerText = customer; 
        document.getElementById('modalTotal').innerText     = 'Rp ' + total;

        // Set payment status
        const statusSelect = document.getElementById('modalStatusSelect');
        
        // Reset options
        Array.from(statusSelect.options).forEach(opt => {
            opt.disabled = false;
            opt.style.display = 'block';
        });

        if (isReadOnly) {
            statusSelect.value = currentStatus;
        } else {
            statusSelect.value = '';
            // Hide and disable the current status option so they must pick a new one
            const currentOpt = statusSelect.querySelector(`option[value="${currentStatus}"]`);
            if (currentOpt) {
                currentOpt.disabled = true;
                currentOpt.style.display = 'none';
            }
        }

        // Set form action ke endpoint yang benar sesuai web.php
        document.getElementById('paymentForm').action = '/admin/orders/payment/' + orderId;
        
        // Set dynamic URL for Download Invoice
        document.getElementById('modalInvoiceBtn').href = '/admin/orders/' + orderId + '/invoice';

        // Isi field bank & sender
        const bankSelect = document.getElementById('modalBank');
        bankSelect.value = senderBank || '';
        document.getElementById('modalSender').value = senderName;

        // Proof file
        const proofInput   = document.getElementById('modalProof');
        const proofPreview = document.getElementById('proofPreview');
        const proofFileNameEl = document.getElementById('proofFileName');
        const proofViewLink   = document.getElementById('proofViewLink');

        const saveBtn = document.getElementById('savePaymentBtn');
        const title   = document.getElementById('modalMainTitle');
        const allInputs = [statusSelect, bankSelect, document.getElementById('modalSender'), proofInput];

        if (isReadOnly) {
            title.innerText = "Payment Detail";
            allInputs.forEach(el => el.disabled = true);
            saveBtn.style.display = 'none';

            // Tampilkan preview file
            proofInput.style.display = 'none';
            if (proofUrl) {
                proofFileNameEl.innerText = proofName || 'payment_proof';
                proofViewLink.href = proofUrl;
                proofPreview.style.display = 'block';
            } else {
                proofPreview.style.display = 'none';
            }
        } else {
            title.innerText = "Update Payment";
            allInputs.forEach(el => el.disabled = false);
            saveBtn.style.display = 'block';
            proofInput.style.display = 'block';
            proofPreview.style.display = 'none';
        }

        togglePaymentFields();

        new bootstrap.Modal(document.getElementById('paymentModal')).show();
    }

    function togglePaymentFields() {
        const status        = document.getElementById('modalStatusSelect').value;
        const fieldsWrapper = document.getElementById('paymentFieldsWrapper');
        const saveBtn       = document.getElementById('savePaymentBtn');

        if (status === 'canceled') {
            fieldsWrapper.style.display = 'none';
            saveBtn.className   = 'btn btn-warning fw-bold w-100 py-2 shadow-sm text-dark';
            saveBtn.style.background = '#ffc107';
        } else {
            fieldsWrapper.style.display = 'block';
            saveBtn.className   = 'btn btn-primary fw-bold w-100 py-2 shadow-sm text-white';
            saveBtn.style.background = 'var(--accent)';
        }
    }

    function sendBillWa() {
        let phone = currentOrderPhone.replace(/\D/g, '');
        if (!phone || phone.length < 5) {
            alert('Nomor telepon customer tidak valid atau tidak tersedia.');
            return;
        }

        const msg = `Hello! ☕\n\nThank you for ordering with *Archipelago Jaya Nusantara*.\n\nHere are your order details:\n\n*Order ID:* ${currentOrderData.orderNumber}\n*Total Bill:* Rp ${currentOrderData.totalStr}\n\nPlease transfer the total amount to the following bank account:\n\n*Bank BCA*\nAccount No: *1234567890*\nName: *Archipelago Jaya Nusantara*\n\nIf you have completed the payment, please attach your payment proof so we can process your order. Thank you!`;
        
        const url = `https://wa.me/${phone}?text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank');
    }

    // Initialize smart PJAX auto refresh
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh(['#auto-update-tbody'], 15000);
    }
</script>
@endsection