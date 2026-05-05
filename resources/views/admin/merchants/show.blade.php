@extends('admin.layouts.app')

@section('title', 'Detail Merchant - Admin Panel')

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
    .status-approved {
        background: #d1fae5;
        color: #059669;
    }
    .action-buttons .btn {
        margin: 5px;
    }
</style>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex gap-2">
            <a href="{{ route('admin.merchants.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Merchant
            </a>
            <a href="{{ route('admin.merchants.approved') }}" class="btn btn-sm btn-success">
                <i class="fas fa-check-circle"></i> Merchant Disetujui
            </a>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-store text-primary"></i> {{ $merchant->nama_toko }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nama Pemilik:</strong> {{ $merchant->nama_pemilik }}</p>
                        <p><strong>Email:</strong> {{ $merchant->email }}</p>
                        <p><strong>No. HP:</strong> {{ $merchant->no_hp }}</p>
                        <p><strong>Status:</strong>
                            <span class="status-badge status-{{ $merchant->status }} ms-2">
                                {{ $merchant->status === 'pending' ? 'Menunggu' : ($merchant->status === 'rejected' ? 'Ditolak' : 'Disetujui') }}
                            </span>
                            @if($merchant->status === 'approved' && $merchant->updated_at->diffInHours(now()) <= 24)
                            <span class="badge bg-warning text-dark ms-2">
                                <i class="fas fa-star"></i> Baru
                            </span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Alamat Toko:</strong></p>
                        <p class="text-muted">{{ $merchant->alamat_toko }}</p>
                        @if($merchant->status === 'approved' && $merchant->updated_at->diffInHours(now()) <= 24)
                        <div class="alert alert-warning py-2 mt-2">
                            <small><i class="fas fa-star"></i> Merchant baru disetujui {{ $merchant->updated_at->diffForHumans() }}</small>
                        </div>
                        @endif
                        <p><strong>ID Mesin:</strong> {{ $merchant->id_mesin }}</p>
                        <p><strong>Diajung:</strong> {{ $merchant->created_at->format('d/m/Y H:i') }}</p>
                        @if($merchant->status === 'approved')
                        <p><strong>Disetujui:</strong> {{ $merchant->updated_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                </div>

                @if($merchant->status === 'rejected')
                <div class="alert alert-warning mt-3">
                    <h6><i class="fas fa-exclamation-triangle"></i> Alasan Penolakan:</h6>
                    @if($merchant->admin_notes)
                        <p>{{ nl2br(e($merchant->admin_notes)) }}</p>
                    @else
                        <p class="text-muted">Tidak ada keterangan tambahan.</p>
                    @endif
                </div>
                @endif

                @if($merchant->admin_notes && $merchant->status !== 'rejected')
                <div class="mt-3">
                    <h6><i class="fas fa-sticky-note"></i> Keterangan Admin:</h6>
                    <p class="text-muted">{{ nl2br(e($merchant->admin_notes)) }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cogs text-primary"></i> Aksi Persetujuan
                </h5>
            </div>
            <div class="card-body">
                @if($merchant->status === 'pending')
                <div class="mb-4">
                    <label for="admin_notes" class="form-label">Keterangan Admin (Opsional):</label>
                    <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3" placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
                </div>

                <div class="d-grid gap-2">
                    <form method="POST" action="{{ route('admin.merchants.approve', $merchant->id) }}">
                        @csrf
                        <input type="hidden" name="admin_notes" id="admin_notes_hidden">
                        <button type="submit" class="btn btn-success text-white w-100" onclick="submitWithNotes()">
                            <i class="fas fa-check"></i> Setujui Merchant
                        </button>
                    </form>
                    
                    <form method="POST" action="{{ route('admin.merchants.reject', $merchant->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="reason" class="form-label">Alasan Penolakan:</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Berikan alasan penolakan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger text-white w-100">
                            <i class="fas fa-times"></i> Tolak Merchant
                        </button>
                    </form>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-info-circle fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Merchant sudah {{ $merchant->status === 'approved' ? 'disetujui' : 'ditolak' }}.</p>
                    @if($merchant->status === 'approved')
                    <div class="d-flex flex-column gap-2">
                        @if($merchant->updated_at->diffInHours(now()) <= 24)
                        <div class="alert alert-warning py-2 mb-2">
                            <small><i class="fas fa-star"></i> Merchant baru disetujui {{ $merchant->updated_at->diffForHumans() }}</small>
                        </div>
                        @endif
                        <a href="{{ route('merchant.dashboard') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-external-link-alt"></i> Lihat Merchant Dashboard
                        </a>
                        <a href="{{ route('admin.merchants.approved') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-check-circle"></i> Lihat Semua Merchant Disetujui
                        </a>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function submitWithNotes() {
    var notes = document.getElementById('admin_notes').value;
    document.getElementById('admin_notes_hidden').value = notes;
}
</script>
@endsection