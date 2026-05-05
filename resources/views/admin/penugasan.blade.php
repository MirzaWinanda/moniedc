<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penugasan Teknisi</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { background: #f4f7fa; font-family: 'Poppins', sans-serif; }
        .sidebar-admin {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: 230px;
            background: #fff;
            border-right: 2px solid #e0e0e0;
            box-shadow: 2px 0 12px rgba(75,73,172,0.07);
            padding: 32px 0 0 0;
            z-index: 1040;
        }
        .header-admin {
            background: #fff;
            border-bottom: 2px solid #e0e0e0;
            padding: 20px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 12px rgba(75,73,172,0.07);
            margin-bottom: 32px;
            position: sticky;
            top: 0;
            z-index: 1020;
            margin-left: 230px;
        }
        @media (max-width: 991px) {
            .sidebar-admin {
                position: static;
                width: 100%;
                box-shadow: none;
                border-right: none;
                padding: 0;
            }
            .header-admin {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
        @media (min-width: 992px) {
            .main-content {
                margin-left: 230px;
            }
        }
        .main-content {
            max-width: 950px;
            margin: 48px auto 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 6px 32px rgba(75,73,172,0.13);
            padding: 44px 36px 36px 36px;
        }
        .penugasan-title { font-size: 2rem; font-weight: 700; color: #4b49ac; margin-bottom: 28px; letter-spacing: -1px; }
        .table thead th { background: #4b49ac; color: #fff; font-weight: 600; border: none; font-size: 1.08rem; }
        .table tbody td { vertical-align: middle; font-size: 1.04rem; }
        .table-striped > tbody > tr:nth-of-type(odd) { background-color: #f7f8fd; }
        .badge-status { font-size: 0.98rem; padding: 6px 16px; border-radius: 8px; font-weight: 500; letter-spacing: 0.5px; }
        .badge-aktif { background: #17a2b8; color: #fff; }
        .badge-selesai { background: #28a745; color: #fff; }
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
        <div class="penugasan-title mb-4">Penugasan Teknisi Aktif</div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Teknisi</th>
                        <th>Merchant</th>
                        <th>Jadwal Kunjungan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $i => $a)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><b>{{ $a->technician->nama }}</b><br><small>{{ $a->technician->no_hp }}</small></td>
                        <td>{{ $a->report->merchant->nama_toko ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($a->jadwal_kunjungan)->translatedFormat('d M Y H:i') }}</td>
                        <td><span class="badge badge-status badge-aktif">Aktif</span></td>
                        <td><a href="{{ route('admin.laporan.detail', $a->report_id) }}" class="btn btn-sm btn-primary">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Belum ada penugasan aktif</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @php
            $riwayat = \App\Models\Assignment::with(['technician', 'report.merchant'])
                ->where('status', 'selesai')
                ->orderByDesc('jadwal_kunjungan')
                ->get();
        @endphp
        @if($riwayat->count())
            <div class="penugasan-title mb-3 mt-5" style="font-size:1.3rem;">Riwayat Penugasan Teknisi</div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Teknisi</th>
                            <th>Merchant</th>
                            <th>Jadwal Kunjungan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $i => $a)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td><b>{{ $a->technician->nama }}</b><br><small>{{ $a->technician->no_hp }}</small></td>
                            <td>{{ $a->report->merchant->nama_toko ?? '-' }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($a->jadwal_kunjungan)->translatedFormat('d M Y H:i') }}</td>
                            <td><span class="badge badge-status badge-selesai">Selesai</span></td>
                            <td><a href="{{ route('admin.laporan.detail', $a->report_id) }}" class="btn btn-sm btn-primary">Detail</a></td>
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