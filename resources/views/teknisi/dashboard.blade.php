<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Teknisi</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7fa; font-family: 'Poppins', sans-serif; }
        .main-content { max-width: 1000px; margin: 48px auto 40px auto; background: #fff; border-radius: 18px; box-shadow: 0 6px 32px rgba(75,73,172,0.13); padding: 44px 36px 36px 36px; }
        .dashboard-title { font-size: 2rem; font-weight: 700; color: #4b49ac; margin-bottom: 28px; letter-spacing: -1px; }
        .table thead th { background: #4b49ac; color: #fff; font-weight: 600; border: none; font-size: 1.08rem; }
        .table tbody td { vertical-align: middle; font-size: 1.04rem; }
        .table-striped > tbody > tr:nth-of-type(odd) { background-color: #f7f8fd; }
        .badge-status { font-size: 0.98rem; padding: 6px 16px; border-radius: 8px; font-weight: 500; letter-spacing: 0.5px; }
        .badge-aktif { background: #17a2b8; color: #fff; }
        .badge-selesai { background: #28a745; color: #fff; }

        /* Mode switch styles */
        .mode-switch {
            display: inline-flex; gap: 8px; align-items: center;
            background: #f1f5ff; border: 1px solid #dbe3ff; padding: 6px 10px; border-radius: 999px;
        }
        .mode-btn { border: none; padding: 6px 12px; border-radius: 999px; background: transparent; color: #4b49ac; font-weight: 600; }
        .mode-btn.active { background: #4b49ac; color: #fff; }

        /* Mobile mode overrides */
        .mode-mobile .main-content { max-width: 100%; margin: 16px auto; padding: 20px 14px; border-radius: 12px; }
        .mode-mobile .dashboard-title { font-size: 1.5rem; margin-bottom: 16px; }
        .mode-mobile .table thead { display: none; }
        .mode-mobile .table tbody tr { display: block; background: #fff; margin-bottom: 12px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); overflow: hidden; }
        .mode-mobile .table tbody td { display: flex; justify-content: space-between; gap: 12px; font-size: 0.95rem; padding: 10px 14px; border-top: 1px solid #f0f0f0; }
        .mode-mobile .table tbody td:first-child { border-top: none; }
        .mode-mobile .table tbody td::before { content: attr(data-label); font-weight: 600; color: #4b49ac; }
        .mode-mobile .btn { width: 100%; }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="dashboard-title mb-0">Dashboard Teknisi</div>
            <div class="d-flex align-items-center gap-3">
                <div class="mode-switch">
                    <span style="font-weight:600;color:#4b49ac">Mode</span>
                    <button type="button" class="mode-btn" id="btnModePc" onclick="setDisplayMode('pc')">PC</button>
                    <button type="button" class="mode-btn" id="btnModeHp" onclick="setDisplayMode('hp')">HP</button>
                </div>
                <a href="{{ route('teknisi.profile') }}" class="btn btn-sm btn-info text-white">
                    <i class="fas fa-user"></i> Profil
                </a>
                @include('teknisi.partials.notifications')
            </div>
        </div>
        <div class="mb-3">Halo, <b>{{ $teknisi->nama }}</b></div>
        <div class="mb-4"><b>Tugas Masuk</b></div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Merchant</th>
                        <th>Deskripsi</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $i => $a)
                    <tr>
                        <td data-label="#">{{ $i+1 }}</td>
                        <td data-label="Merchant">{{ $a->report->merchant->nama_toko ?? '-' }}</td>
                        <td data-label="Deskripsi">{{ \Illuminate\Support\Str::limit($a->report->deskripsi, 40) }}</td>
                        <td data-label="Jadwal">{{ \Illuminate\Support\Carbon::parse($a->jadwal_kunjungan)->translatedFormat('d M Y H:i') }}</td>
                        <td data-label="Status"><span class="badge badge-status badge-aktif">Aktif</span></td>
<td data-label="Aksi"><a href="{{ route('teknisi.laporan.detail', $a->id) }}" class="btn btn-sm btn-primary">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Tidak ada tugas masuk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @php
            $riwayat = \App\Models\Assignment::with(['report.merchant'])
                ->where('technician_id', $teknisi->id)
                ->where('status', 'selesai')
                ->orderByDesc('jadwal_kunjungan')
                ->get();
        @endphp
        @if($riwayat->count())
            <div class="dashboard-title mb-3 mt-5" style="font-size:1.3rem;">Riwayat Tugas Saya</div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Merchant</th>
                            <th>Deskripsi</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $i => $a)
                        <tr>
                            <td data-label="#">{{ $i+1 }}</td>
                            <td data-label="Merchant">{{ $a->report->merchant->nama_toko ?? '-' }}</td>
                            <td data-label="Deskripsi">{{ \Illuminate\Support\Str::limit($a->report->deskripsi, 40) }}</td>
                            <td data-label="Jadwal">{{ \Illuminate\Support\Carbon::parse($a->jadwal_kunjungan)->translatedFormat('d M Y H:i') }}</td>
                            <td data-label="Status"><span class="badge badge-status badge-selesai">Selesai</span></td>
                            <td data-label="Aksi"><a href="{{ route('teknisi.laporan.detail', $a->id) }}" class="btn btn-sm btn-primary">Detail</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        // Apply saved mode from localStorage
        const savedMode = localStorage.getItem('teknisi_display_mode') || 'pc';
        setDisplayMode(savedMode);
    });

    function setDisplayMode(mode) {
        const body = document.body;
        const btnPc = document.getElementById('btnModePc');
        const btnHp = document.getElementById('btnModeHp');
        
        if (mode === 'hp') {
            body.classList.add('mode-mobile');
            btnHp.classList.add('active');
            btnPc.classList.remove('active');
        } else {
            body.classList.remove('mode-mobile');
            btnPc.classList.add('active');
            btnHp.classList.remove('active');
            mode = 'pc';
        }
        localStorage.setItem('teknisi_display_mode', mode);
    }
</script>
</body>
</html>