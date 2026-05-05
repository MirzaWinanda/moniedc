<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan Masuk</title>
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
            transition: transform 0.3s;
        }
        .sidebar-admin .nav-link {
            color: #4b49ac;
            font-weight: 500;
            padding: 14px 32px;
            font-size: 1.08rem;
            border-radius: 0 24px 24px 0;
            margin-bottom: 6px;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-admin .nav-link.active, .sidebar-admin .nav-link:hover {
            background: #4b49ac;
            color: #fff;
        }
        .sidebar-admin .sidebar-title {
            font-weight: 700;
            font-size: 1.3rem;
            color: #4b49ac;
            margin-bottom: 32px;
            text-align: center;
        }
        .sidebar-overlay {
            display: none;
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.18);
            z-index: 1039;
        }
        .sidebar-toggle-btn {
            display: none;
            background: none; border: none;
            font-size: 1.8rem;
            color: #4b49ac;
            margin-right: 18px;
        }
        @media (max-width: 991px) {
            .sidebar-admin {
                transform: translateX(-100%);
                width: 220px;
            }
            .sidebar-admin.open {
                transform: translateX(0);
            }
            .sidebar-overlay.open {
                display: block;
            }
            .sidebar-toggle-btn {
                display: inline-block;
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
        .main-content {
            margin-left: 230px;
            padding: 32px 24px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-right: 24px;
            margin-bottom: 24px;
        }
        @media (min-width: 992px) {
            .main-content {
                margin-left: 230px;
            }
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
        .header-admin .admin-name {
            font-weight: 700;
            font-size: 1.2rem;
            color: #4b49ac !important;
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        .filter-bar { margin-bottom: 24px; display: flex; gap: 12px; align-items: center; }
        .table { 
            background: #fff; 
            color: #333 !important;
        }
        .table thead th { 
            background: #4b49ac; 
            color: #fff !important; 
            font-weight: 600; 
            border: none; 
        }
        .table tbody td {
            color: #333 !important;
            font-weight: 500;
            border-color: #e9ecef;
        }
        .badge-status { font-size: 0.95rem; }
        .badge-pending { background: #ffc107; color: #333; }
        .badge-proses { background: #17a2b8; color: #fff; }
        .badge-selesai { background: #28a745; color: #fff; }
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
        <h2 class="mb-4" style="color: #4b49ac !important; font-weight: 700 !important;">Daftar Laporan Masuk</h2>
        <form class="filter-bar" method="get">
            <label>Status:</label>
            <select name="status" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="pending" {{ $status=='pending' ? 'selected' : '' }}>Baru</option>
                <option value="dalam_penanganan" {{ $status=='dalam_penanganan' ? 'selected' : '' }}>Dalam Penanganan</option>
                <option value="selesai" {{ $status=='selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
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
                        <td><a href="{{ route('admin.laporan.detail', $report->id) }}" class="btn btn-sm btn-primary">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Belum ada laporan</td></tr>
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
        });
    </script>
</body>
</html>