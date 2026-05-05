<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fa; font-family: 'Poppins', sans-serif; }
        .sidebar-admin {
            position: fixed; top: 0; left: 0; bottom: 0; width: 230px;
            background: #fff; border-right: 2px solid #e0e0e0;
            box-shadow: 2px 0 12px rgba(75,73,172,0.07); padding: 32px 0 0 0; z-index: 1040;
        }
        .main-content { margin-left: 230px; padding: 20px; }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 24px rgba(75,73,172,0.10); }
        .nav-tabs .nav-link { color: #4b49ac; font-weight: 600; }
        .nav-tabs .nav-link.active { background: #4b49ac; color: #fff; border: none; }
        .status-badge { font-size: 0.8rem; }
        .btn-sm { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
        .filter-section { background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>
    @include('admin.sidebar')
    
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fas fa-clipboard-list me-2"></i>Manajemen Laporan</h3>
            <div class="d-flex gap-2">
                <span class="badge bg-primary">{{ $totalReports }} Total Laporan</span>
                <span class="badge bg-warning">{{ $pendingReports }} Pending</span>
                <span class="badge bg-info">{{ $activeReports }} Dalam Penanganan</span>
                <span class="badge bg-success">{{ $completedReports }} Selesai</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="dalam_penanganan" {{ request('status') == 'dalam_penanganan' ? 'selected' : '' }}>Dalam Penanganan</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Nama toko" value="{{ request('lokasi') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Teknisi</label>
                    <select name="teknisi" class="form-select">
                        <option value="">Semua Teknisi</option>
                        @foreach($teknisis as $teknisi)
                            <option value="{{ $teknisi->id }}" {{ request('teknisi') == $teknisi->id ? 'selected' : '' }}>
                                {{ $teknisi->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-refresh me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tab Navigation -->
        <ul class="nav nav-tabs mb-4" id="laporanTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
                    <i class="fas fa-list me-1"></i>Semua ({{ $totalReports }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button">
                    <i class="fas fa-clock me-1"></i>Pending ({{ $pendingReports }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button">
                    <i class="fas fa-tools me-1"></i>Dalam Penanganan ({{ $activeReports }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button">
                    <i class="fas fa-check-circle me-1"></i>Selesai ({{ $completedReports }})
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="laporanTabContent">
            <!-- Semua Laporan -->
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Merchant</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Teknisi</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $i => $report)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>
                                    <strong>{{ $report->merchant->nama_toko }}</strong><br>
                                    <small class="text-muted">{{ $report->merchant->alamat_toko }}</small>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="{{ $report->deskripsi }}">
                                        {{ $report->deskripsi }}
                                    </div>
                                    @if($report->foto)
                                        <small class="text-info"><i class="fas fa-image me-1"></i>Ada foto</small>
                                    @endif
                                </td>
                                <td>
                                    @if($report->status == 'pending')
                                        <span class="badge bg-warning status-badge">Pending</span>
                                    @elseif($report->status == 'dalam_penanganan')
                                        <span class="badge bg-info status-badge">Dalam Penanganan</span>
                                    @else
                                        <span class="badge bg-success status-badge">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    @if($report->assignment && $report->assignment->technician)
                                        <div class="d-flex align-items-center">
                                            @if($report->assignment->technician->foto)
                                                <img src="{{ asset('storage/'.$report->assignment->technician->foto) }}" 
                                                     alt="Foto" style="width:24px;height:24px;border-radius:50%;margin-right:8px;">
                                            @endif
                                            <span>{{ $report->assignment->technician->nama }}</span>
                                        </div>
                                        <small class="text-muted">{{ $report->assignment->jadwal_kunjungan }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $report->waktu_lapor->format('d/m/Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.laporan.detail', $report->id) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($report->status == 'pending')
                                            <button class="btn btn-sm btn-outline-success" 
                                                    onclick="assignTechnician({{ $report->id }})" title="Tugaskan Teknisi">
                                                <i class="fas fa-user-plus"></i>
                                            </button>
                                        @endif
                                        
                                        @if($report->status == 'dalam_penanganan' && $report->assignment)
                                            <button class="btn btn-sm btn-outline-warning" 
                                                    onclick="markCompleted({{ $report->assignment->id }})" title="Tandai Selesai">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i><br>
                                    Tidak ada laporan ditemukan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pending -->
            <div class="tab-pane fade" id="pending" role="tabpanel">
                <!-- Same table but filtered for pending -->
            </div>

            <!-- Dalam Penanganan -->
            <div class="tab-pane fade" id="active" role="tabpanel">
                <!-- Same table but filtered for active -->
            </div>

            <!-- Selesai -->
            <div class="tab-pane fade" id="completed" role="tabpanel">
                <!-- Same table but filtered for completed -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function assignTechnician(reportId) {
            window.location.href = `/admin/laporan/${reportId}`;
        }
        
        function markCompleted(assignmentId) {
            if (confirm('Tandai penugasan ini sebagai selesai?')) {
                fetch(`/admin/penugasan/${assignmentId}/selesai`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }).then(() => {
                    location.reload();
                });
            }
        }
    </script>
</body>
</html> 