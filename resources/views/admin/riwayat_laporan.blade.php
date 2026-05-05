<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { background: #f4f7fa; font-family: 'Poppins', sans-serif; }
        .main-content { max-width: 1100px; margin: 48px auto 40px auto; background: #fff; border-radius: 18px; box-shadow: 0 6px 32px rgba(75,73,172,0.13); padding: 44px 36px 36px 36px; }
        .riwayat-title { font-size: 2rem; font-weight: 700; color: #4b49ac; margin-bottom: 28px; letter-spacing: -1px; }
        .filter-bar { margin-bottom: 28px; display: flex; gap: 16px; align-items: end; flex-wrap: wrap; }
        .filter-bar label { font-weight: 600; color: #4b49ac; }
        .table thead th { background: #4b49ac; color: #fff; font-weight: 600; border: none; font-size: 1.08rem; }
        .table tbody td { vertical-align: middle; font-size: 1.04rem; }
        .table-striped > tbody > tr:nth-of-type(odd) { background-color: #f7f8fd; }
        .badge-status { font-size: 0.98rem; padding: 6px 16px; border-radius: 8px; font-weight: 500; letter-spacing: 0.5px; }
        .badge-pending { background: #ffc107; color: #333; }
        .badge-proses { background: #17a2b8; color: #fff; }
        .badge-selesai { background: #28a745; color: #fff; }
        .export-buttons .btn { font-weight: 600; padding: 10px 20px; border-radius: 8px; }
        .export-buttons .btn:hover { transform: translateY(-2px); transition: all 0.3s ease; }
        @media print {
            .export-buttons, .filter-bar, .btn { display: none !important; }
            .main-content { box-shadow: none !important; padding: 20px !important; }
            .table { font-size: 12px !important; }
        }
    </style>
</head>
<body>
    @include('admin.sidebar')
    <div class="header-admin">
        <div class="admin-name">Halo, {{ $admin->nama }} (Admin)</div>
        <div class="d-flex align-items-center">
            @include('admin.partials.notifications')
            <div class="ms-3"><span class="badge bg-primary">Admin Panel</span></div>
        </div>
    </div>
    <div class="main-content">
        <div class="riwayat-title mb-4">Riwayat Laporan</div>
        
        <!-- Export Buttons -->
        <div class="export-buttons mb-4">
            <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-success" onclick="exportPDF()">
                    <i class="fas fa-file-pdf"></i> Cetak PDF
                </button>
                <button type="button" class="btn btn-info" onclick="exportMonthlyReport()">
                    <i class="fas fa-calendar-alt"></i> Laporan Bulanan
                </button>
                <button type="button" class="btn btn-secondary" onclick="exportExcel()">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </div>
        </div>
        
        <form class="filter-bar" method="get">
            <div>
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Baru</option>
                    <option value="dalam_penanganan" {{ request('status')=='dalam_penanganan' ? 'selected' : '' }}>Dalam Penanganan</option>
                    <option value="selesai" {{ request('status')=='selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div>
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>
            <div>
                <label>Nama Toko</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Cari nama toko..." value="{{ request('lokasi') }}">
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Merchant</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Waktu Lapor</th>
                        <th>Teknisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $i => $report)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $report->merchant->nama_toko ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($report->deskripsi, 40) }}</td>
                        <td>
                            @if($report->status=='pending')
                                <span class="badge badge-status badge-pending">Baru</span>
                            @elseif($report->status=='dalam_penanganan')
                                <span class="badge badge-status badge-proses">Dalam Penanganan</span>
                            @elseif($report->status=='selesai')
                                <span class="badge badge-status badge-selesai">Selesai</span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Carbon::parse($report->waktu_lapor)->translatedFormat('d M Y H:i') }}</td>
                        <td>
                            @if($report->assignment && $report->assignment->technician)
                                <span class="badge bg-info text-dark">{{ $report->assignment->technician->nama }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><a href="{{ route('admin.laporan.detail', $report->id) }}" class="btn btn-sm btn-primary">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">Tidak ada laporan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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
            
            // Export functions
            window.exportPDF = function() {
                // Get current filter parameters
                const status = $('select[name="status"]').val();
                const tanggal = $('input[name="tanggal"]').val();
                const lokasi = $('input[name="lokasi"]').val();
                
                // Create export URL
                let exportUrl = '{{ route("admin.reports.export.pdf") }}?';
                if (status) exportUrl += 'status=' + status + '&';
                if (tanggal) exportUrl += 'tanggal=' + tanggal + '&';
                if (lokasi) exportUrl += 'lokasi=' + lokasi + '&';
                
                // Open in new window for PDF download
                window.open(exportUrl, '_blank');
            };
            
            window.exportMonthlyReport = function() {
                // Get current month and year
                const now = new Date();
                const month = now.getMonth() + 1;
                const year = now.getFullYear();
                
                // Create monthly report URL
                let exportUrl = '{{ route("admin.reports.export.monthly") }}?';
                exportUrl += 'month=' + month + '&';
                exportUrl += 'year=' + year + '&';
                
                // Add current filters
                const status = $('select[name="status"]').val();
                const lokasi = $('input[name="lokasi"]').val();
                if (status) exportUrl += 'status=' + status + '&';
                if (lokasi) exportUrl += 'lokasi=' + lokasi + '&';
                
                // Open in new window for PDF download
                window.open(exportUrl, '_blank');
            };
            
            window.exportExcel = function() {
                // Get current filter parameters
                const status = $('select[name="status"]').val();
                const tanggal = $('input[name="tanggal"]').val();
                const lokasi = $('input[name="lokasi"]').val();
                
                // Create export URL
                let exportUrl = '{{ route("admin.reports.export.excel") }}?';
                if (status) exportUrl += 'status=' + status + '&';
                if (tanggal) exportUrl += 'tanggal=' + tanggal + '&';
                if (lokasi) exportUrl += 'lokasi=' + lokasi + '&';
                
                // Open in new window for Excel download
                window.open(exportUrl, '_blank');
            };
        });
    </script>
</body>
</html>