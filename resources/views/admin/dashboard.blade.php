@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h2 class="mb-4">Dashboard Admin</h2>

<div class="info-cards">
    <div class="info-card">
        <div class="label">Jumlah Laporan Masuk</div>
        <div class="value">{{ $totalReports }}</div>
    </div>
    <div class="info-card">
        <div class="label">Status Baru</div>
        <div class="value">{{ $statusBaru }}</div>
    </div>
    <div class="info-card">
        <div class="label">Dalam Penanganan</div>
        <div class="value">{{ $statusProses }}</div>
    </div>
    <div class="info-card">
        <div class="label">Selesai</div>
        <div class="value">{{ $statusSelesai }}</div>
    </div>
    <div class="info-card merchant-card">
        <div class="label">Merchant Disetujui</div>
        <div class="value">{{ $approvedMerchants ?? 0 }}</div>
        <a href="{{ route('admin.merchants.approved') }}" class="btn btn-light btn-sm mt-2">
            <i class="fas fa-eye"></i> Lihat Semua
        </a>
    </div>
    <div class="info-card pending-card">
        <div class="label">Merchant Pending</div>
        <div class="value">{{ $pendingMerchants ?? 0 }}</div>
        <a href="{{ route('admin.merchants.index') }}" class="btn btn-light btn-sm mt-2">
            <i class="fas fa-clock"></i> Review
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span>Ringkasan Status Laporan</span>
                <small class="text-muted">Tahun {{ $currentYear ?? now()->year }}</small>
            </div>
            <div class="card-body py-3">
                <canvas id="monthlyStackedChart" class="chart-compact" height="110"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body py-3">
                <canvas id="merchantsDoughnutChart" class="chart-compact" height="120"></canvas>
            </div>
        </div>
    </div>
</div>


<!-- Toast Notification -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1050;">
    <div id="newMerchantToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-success text-white">
            <i class="fas fa-check-circle me-2"></i>
            <strong class="me-auto">Merchant Baru Disetujui</strong>
            <small class="text-white-50">Baru saja</small>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Ada merchant baru yang telah disetujui!
        </div>
    </div>
    
    <div id="newPendingMerchantToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-warning text-dark">
            <i class="fas fa-user-plus me-2"></i>
            <strong class="me-auto">Merchant Baru Pending</strong>
            <small class="text-dark-50">Baru saja</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Ada merchant baru yang menunggu approval!
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.info-cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 30px;
}
.info-card {
    background: #4b49ac;
    color: #fff;
    border-radius: 12px;
    padding: 24px 20px;
    flex: 1 1 200px;
    min-width: 200px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    margin-bottom: 20px;
    text-align: center;
}
.info-card .label {
    font-size: 1.1rem;
    font-weight: 600;
}
.info-card .value {
    font-size: 2rem;
    font-weight: 700;
}
.merchant-card {
    background: #10b981 !important;
}
.merchant-card .btn {
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    transition: all 0.3s ease;
}
.merchant-card .btn:hover {
    background: rgba(255,255,255,0.3);
    color: white;
}
.pending-card {
    background: #f59e0b !important;
}
.pending-card .btn {
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    transition: all 0.3s ease;
}
.pending-card .btn:hover {
    background: rgba(255,255,255,0.3);
    color: white;
}
.chart-compact { max-height: 220px; }
.card-body { padding: 20px; }
.card-header { border-bottom: 1px solid #eee; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check for newly approved merchants every 30 seconds
    let lastApprovedCount = {{ $approvedMerchants ?? 0 }};
    let lastPendingCount = {{ $pendingMerchants ?? 0 }};
    
    setInterval(function() {
        fetch('/admin/check-new-merchants')
            .then(response => response.json())
            .then(data => {
                if (data.approvedCount > lastApprovedCount) {
                    // Show toast notification for approved merchants
                    const toast = new bootstrap.Toast(document.getElementById('newMerchantToast'));
                    toast.show();
                    
                    // Update the count in the dashboard
                    const countElement = document.querySelector('.merchant-card .value');
                    if (countElement) {
                        countElement.textContent = data.approvedCount;
                    }
                    
                    lastApprovedCount = data.approvedCount;
                }
                
                if (data.pendingCount > lastPendingCount) {
                    // Show toast notification for pending merchants
                    const toast = new bootstrap.Toast(document.getElementById('newPendingMerchantToast'));
                    toast.show();
                    
                    // Update the count in the dashboard
                    const countElement = document.querySelector('.pending-card .value');
                    if (countElement) {
                        countElement.textContent = data.pendingCount;
                    }
                    
                    lastPendingCount = data.pendingCount;
                }
            })
            .catch(error => console.log('Error checking new merchants:', error));
    }, 30000); // Check every 30 seconds
    // Removed left chart (status bar simple) per request

    // Stacked Bar Chart - Monthly reports by status
    const monthlyPending = @json($monthlyPending ?? []);
    const monthlyProses = @json($monthlyProses ?? []);
    const monthlyCompleted = @json($monthlyCompleted ?? []);
    const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const stackedCtx = document.getElementById('monthlyStackedChart');
    if (stackedCtx && months.length) {
        new Chart(stackedCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    { label: 'Pending', data: monthlyPending, backgroundColor: '#f59e0b', borderRadius: 6, stack: 'total' },
                    { label: 'Dalam Penanganan', data: monthlyProses, backgroundColor: '#3b82f6', borderRadius: 6, stack: 'total' },
                    { label: 'Selesai', data: monthlyCompleted, backgroundColor: '#10b981', borderRadius: 6, stack: 'total' },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' }, tooltip: { enabled: true } },
                scales: {
                    x: { stacked: true, grid: { display: false } },
                    y: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f1f1' } }
                }
            }
        });
    }

    // Doughnut - Merchants composition
    const merchantsSummary = @json($merchantsSummary ?? ['approved' => 0, 'pending' => 0]);
    const merchCtx = document.getElementById('merchantsDoughnutChart');
    if (merchCtx) {
        new Chart(merchCtx, {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending'],
                datasets: [{
                    data: [merchantsSummary.approved || 0, merchantsSummary.pending || 0],
                    backgroundColor: ['#10b981', '#f59e0b'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                cutout: '70%'
            }
        });
    }
});
</script>
@endpush