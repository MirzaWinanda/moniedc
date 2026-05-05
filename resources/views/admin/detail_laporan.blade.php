@php
    use Illuminate\Support\Carbon;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { background: #f4f7fa; font-family: 'Poppins', sans-serif; }
        .main-content { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 32px 24px; }
        .detail-title { font-size: 1.5rem; font-weight: 700; color: #4b49ac; margin-bottom: 24px; }
        .detail-label { font-weight: 600; color: #4b49ac; }
        .detail-value { margin-bottom: 12px; }
        .badge-status { font-size: 1rem; }
        .badge-pending { background: #ffc107; color: #333; }
        .badge-proses { background: #17a2b8; }
        .badge-selesai { background: #28a745; }
        .foto-laporan { max-width: 220px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); margin-bottom: 18px; }
        .btn-tugaskan { background: #4b49ac; color: #fff; font-weight: 600; border-radius: 8px; padding: 10px 28px; }
        .btn-tugaskan:hover { background: #37348c; color: #fff; }
    </style>
</head>
<body>
    @include('admin.sidebar')
    <div class="header-admin">
        <div class="admin-name">Halo, {{ $admin->nama }} (Admin)</div>
        <div class="d-flex align-items-center">
            @include('admin.partials.notifications')
            <span class="badge bg-primary ms-3">Admin Panel</span>
        </div>
    </div>
    <div class="main-content">
        <div class="detail-title mb-4">Detail Laporan</div>
        @if($report->assignment && $report->assignment->status=='aktif')
        <div class="alert alert-info mb-4">
            <strong>Penugasan Teknisi:</strong><br>
            Teknisi: <b>{{ $report->assignment->technician->nama }}</b> <br>
            Email: {{ $report->assignment->technician->email }} <br>
            No HP: {{ $report->assignment->technician->no_hp }} <br>
            Jadwal Kunjungan: {{ \Illuminate\Support\Carbon::parse($report->assignment->jadwal_kunjungan)->translatedFormat('d M Y H:i') }} <br>
            Status: <span class="badge bg-info text-dark">Sedang Bertugas</span>
            <form action="{{ route('admin.penugasan.selesai', $report->assignment->id) }}" method="post" class="mt-3 d-inline">
                @csrf
                <button type="submit" class="btn btn-success">Selesaikan Penugasan</button>
            </form>
        </div>
        @endif
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="detail-label">Merchant</div>
                <div class="detail-value">{{ $report->merchant->nama_toko ?? '-' }}</div>
                <div class="detail-label">TID</div>
                <div class="detail-value">{{ $report->merchant->id_mesin ?? '-' }}</div>
                <div class="detail-label">Alamat Toko</div>
                <div class="detail-value">{{ $report->merchant->alamat_toko ?? '-' }}</div>
                <div class="detail-label">Nama Pemilik</div>
                <div class="detail-value">{{ $report->merchant->nama_pemilik ?? '-' }}</div>
                <div class="detail-label">No HP</div>
                <div class="detail-value">{{ $report->merchant->no_hp ?? '-' }}</div>
            </div>
            <div class="col-md-6">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    @if($report->status=='pending')
                        <span class="badge badge-status badge-pending">Baru</span>
                    @elseif($report->status=='dalam_penanganan')
                        <span class="badge badge-status badge-proses">Dalam Penanganan</span>
                    @elseif($report->status=='selesai')
                        <span class="badge badge-status badge-selesai">Selesai</span>
                    @else
                        <span class="badge bg-secondary">-</span>
                    @endif
                </div>
                <div class="detail-label">Waktu Lapor</div>
                <div class="detail-value">{{ Carbon::parse($report->waktu_lapor)->translatedFormat('d M Y H:i') }}</div>
                <div class="detail-label">Foto Kerusakan</div>
                <div class="detail-value">
                    @if($report->foto)
                        <img src="{{ asset('storage/'.$report->foto) }}" class="foto-laporan" alt="Foto Kerusakan">
                    @else
                        <span class="text-muted">Tidak ada foto</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="mb-3">
            <div class="detail-label">Deskripsi Kerusakan</div>
            <div class="detail-value">{{ $report->deskripsi }}</div>
        </div>
        @if($report->status!='selesai' && (!isset($report->assignment) || $report->assignment?->status!='aktif'))
        <form action="{{ route('admin.tugaskan', $report->id) }}" method="post" class="mt-4">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Teknisi</label>
                <select name="technician_id" class="form-select" required>
                    <option value="">-- Pilih Teknisi --</option>
                    @foreach($teknisis as $teknisi)
                        <option value="{{ $teknisi->id }}">{{ $teknisi->nama }} ({{ $teknisi->no_hp }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jadwal Kunjungan</label>
                <input type="datetime-local" name="jadwal_kunjungan" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-tugaskan">Tugaskan Teknisi</button>
        </form>
        @endif
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
            
            // Toggle sidebar on mobile
            $('#sidebarToggler').on('click', function() {
                $('.sidebar-admin').toggleClass('show');
            });
            
            // Toggle sidebar width
            $('#toggleSidebar').on('click', function() {
                var sidebar = $('.sidebar-admin');
                var mainContent = $('.main-content');
                var header = $('.header-admin');
                
                if (sidebar.width() > 100) {
                    sidebar.css('width', '80px');
                    mainContent.css('margin-left', '80px');
                    header.css('margin-left', '80px');
                    $('.sidebar-admin .nav-link span, .sidebar-title, .user-profile div, .text-muted, .px-3.mb-2').hide();
                    $('#toggleSidebar i').removeClass('fa-chevron-left').addClass('fa-chevron-right');
                } else {
                    sidebar.css('width', '250px');
                    mainContent.css('margin-left', '250px');
                    header.css('margin-left', '250px');
                    setTimeout(function() {
                        $('.sidebar-admin .nav-link span, .sidebar-title, .user-profile div, .text-muted, .px-3.mb-2').fadeIn();
                    }, 150);
                    $('#toggleSidebar i').removeClass('fa-chevron-right').addClass('fa-chevron-left');
                }
            });
        });
    </script>
</body>
</html>