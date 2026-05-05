@extends('admin.layouts.app')

@section('title', 'Approval Merchant - Admin Panel')

@section('content')
<style>
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8em;
        font-weight: 600;
    }
    .status-pending {
        background: #fef3c7;
        color: #d97706;
    }
    .status-rejected {
        background: #fecaca;
        color: #dc2626;
    }
    
    /* Enhance button styling */
    .btn-success {
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }
    
    .btn-success:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transform: translateY(-1px);
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-store text-primary"></i> Approval Merchant
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Kelola persetujuan merchant baru dan yang ditolak
                    <div class="mt-2">
                        <a href="{{ route('admin.merchants.approved') }}" class="btn btn-success btn-sm" 
                           title="Klik untuk melihat daftar merchant yang sudah disetujui"
                           onmouseover="this.style.transform='scale(1.05)'" 
                           onmouseout="this.style.transform='scale(1)'">
                            <i class="fas fa-check-circle"></i> Lihat Merchant Disetujui
                            @php
                                $approvedCount = \App\Models\Merchant::where('status', 'approved')->count();
                            @endphp
                            @if($approvedCount > 0)
                                <span class="badge bg-light text-dark ms-1">{{ $approvedCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>

                <!-- Bulk Actions -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                                <label class="form-check-label" for="selectAll">
                                    Pilih Semua
                                </label>
                            </div>
                            <div class="text-muted small">
                                Total: {{ $merchants->count() }} merchant
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3" id="bulkActions" style="display: none;">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong id="selectedCount">0</strong> merchant dipilih
                                </div>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success btn-sm" onclick="bulkApprove()">
                                        <i class="fas fa-check"></i> Setujui Semua
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="bulkReject()">
                                        <i class="fas fa-times"></i> Tolak Semua
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="clearSelection()">
                                        <i class="fas fa-times-circle"></i> Batal
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif



                <div class="row">
                    @foreach($merchants as $merchant)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="merchant-checkbox" value="{{ $merchant->id }}" onchange="updateBulkActions()">
                                        <h5 class="card-title mb-0">{{ $merchant->nama_toko }}</h5>
                                    </div>
                                    <span class="status-badge status-{{ $merchant->status }}">
                                        {{ $merchant->status === 'pending' ? 'Menunggu' : 'Ditolak' }}
                                    </span>
                                </div>
                                
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user"></i> {{ $merchant->nama_pemilik }}
                                </p>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-envelope"></i> {{ $merchant->email }}
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-phone"></i> {{ $merchant->no_hp }}
                                </p>
                                
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-map-marker-alt"></i> {{ $merchant->alamat_toko }}
                                </p>
                                
                                <p class="text-muted small">
                                    <i class="fas fa-calendar"></i> Diajung: {{ $merchant->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            
                            <div class="card-footer bg-white border-top-0">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.merchants.show', $merchant->id) }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($merchants->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Tidak Ada Merchant yang Menunggu Persetujuan</h4>
                    <p class="text-muted">Semua merchant telah diapprove atau sudah ditolak.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Bulk Rejection Modal -->
<div class="modal fade" id="bulkRejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Merchant Terpilih</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkRejectForm" method="POST" action="{{ route('admin.merchants.bulk.reject') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bulkRejectReason" class="form-label">Alasan Penolakan:</label>
                        <textarea class="form-control" id="bulkRejectReason" name="reason" rows="3" placeholder="Berikan alasan penolakan untuk semua merchant..." required></textarea>
                    </div>
                    <input type="hidden" name="merchant_ids" id="bulkRejectIds">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.merchant-checkbox:checked');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');
    const selectAllCheckbox = document.getElementById('selectAll');
    const totalCheckboxes = document.querySelectorAll('.merchant-checkbox');
    
    if (checkboxes.length > 0) {
        bulkActions.style.display = 'block';
        selectedCount.textContent = checkboxes.length;
    } else {
        bulkActions.style.display = 'none';
    }
    
    // Update select all checkbox
    if (checkboxes.length === totalCheckboxes.length) {
        selectAllCheckbox.checked = true;
        selectAllCheckbox.indeterminate = false;
    } else if (checkboxes.length > 0) {
        selectAllCheckbox.checked = false;
        selectAllCheckbox.indeterminate = true;
    } else {
        selectAllCheckbox.checked = false;
        selectAllCheckbox.indeterminate = false;
    }
}

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const merchantCheckboxes = document.querySelectorAll('.merchant-checkbox');
    
    merchantCheckboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
    
    updateBulkActions();
}

function clearSelection() {
    const checkboxes = document.querySelectorAll('.merchant-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = false);
    updateBulkActions();
}

function bulkApprove() {
    const checkboxes = document.querySelectorAll('.merchant-checkbox:checked');
    const merchantIds = Array.from(checkboxes).map(cb => cb.value);
    
    if (merchantIds.length === 0) {
        alert('Pilih merchant yang ingin disetujui');
        return;
    }
    
    if (confirm(`Apakah Anda yakin ingin menyetujui ${merchantIds.length} merchant?`)) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.merchants.bulk.approve") }}';
        
        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        // Add merchant IDs
        const idsInput = document.createElement('input');
        idsInput.type = 'hidden';
        idsInput.name = 'merchant_ids';
        idsInput.value = JSON.stringify(merchantIds);
        form.appendChild(idsInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function bulkReject() {
    const checkboxes = document.querySelectorAll('.merchant-checkbox:checked');
    const merchantIds = Array.from(checkboxes).map(cb => cb.value);
    
    if (merchantIds.length === 0) {
        alert('Pilih merchant yang ingin ditolak');
        return;
    }
    
    document.getElementById('bulkRejectIds').value = JSON.stringify(merchantIds);
    const modal = new bootstrap.Modal(document.getElementById('bulkRejectModal'));
    modal.show();
}
</script>
@endpush