<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Merchant</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usA10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background: #f4f7fa;
            font-family: 'Poppins', sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: #4b49ac;
            color: #fff;
            padding: 30px 0 0 0;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            z-index: 1050;
            width: 220px;
            transform: translateX(-100%);
            transition: transform 0.3s;
            box-shadow: 2px 0 12px rgba(75,73,172,0.08);
        }
        .sidebar.show {
            transform: translateX(0);
        }
        .sidebar .nav-link {
            color: #fff;
            font-weight: 500;
            margin-bottom: 10px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #fff;
            color: #4b49ac;
            box-shadow: 0 2px 8px rgba(75,73,172,0.08);
        }
        .sidebar .sidebar-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
            padding: 0 20px;
        }
        .content-area {
            margin-left: 220px;
            background: #f4f7fa;
            min-height: 100vh;
            padding: 20px;
            transition: margin-left 0.3s;
        }
        .navbar {
            background: #fff;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .hamburger {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #4b49ac;
            cursor: pointer;
        }
        .navbar .navbar-brand {
            font-size: 1.3rem;
            font-weight: 700;
            color: #4b49ac;
        }
        .navbar .navbar-text {
            color: #666;
            font-weight: 500;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: none;
            margin-bottom: 20px;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            color: #333;
        }
        @media (max-width: 768px) {
            .content-area {
                margin-left: 0;
            }
        }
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
        .login-section {
            max-width: 400px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-title">MONIEDC</div>
        <nav class="nav flex-column px-3">
            <a class="nav-link" href="{{ route('merchant.dashboard') }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a class="nav-link" href="{{ route('merchant.report.create') }}">
                <i class="fas fa-plus-circle"></i> Buat Laporan
            </a>
            <a class="nav-link" href="{{ route('merchant.profile') }}">
                <i class="fas fa-user"></i> Profile
            </a>
            <a class="nav-link" href="{{ route('merchant.report.history') }}">
                <i class="fas fa-receipt"></i> Laporan Ku
            </a>
            <form method="POST" action="{{ route('merchant.logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="nav-link btn btn-link text-start text-white">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="content-area" id="contentArea">
        <!-- Status Approval Section -->
        @if(Auth::guard('merchant')->check())
            @if(Auth::guard('merchant')->user()->status === 'pending')
                <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-clock"></i> <strong>Pending Approval:</strong> Akun Anda masih menunggu persetujuan dari admin. Silakan cek kembali nanti.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(Auth::guard('merchant')->user()->status === 'rejected')
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Account Rejected:</strong> Akun Anda telah ditolak oleh admin. {{ Auth::guard('merchant')->user()->admin_notes ?: 'Silakan hubungi administrator untuk informasi lebih lanjut.' }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endif

        <!-- Please continue viewing the current content from line 98 onwards to see existing dashboard content -->
        <nav class="navbar">
            <button class="hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand" href="{{ route('merchant.dashboard') }}">Merchant Dashboard</a>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3">
                    Status: <span class="status-badge status-{{ Auth::guard('merchant')->user()->status }}">{{ Auth::guard('merchant')->user()->status === 'pending' ? 'Pending' : (Auth::guard('merchant')->user()->status === 'rejected' ? 'Rejected' : 'Approved') }}</span>
                </span>
                <div class="dropdown">
                    <button class="btn btn-link dropdown-toggle text-decoration-none" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        @if(Auth::guard('merchant')->user()->foto)
                            <img src="{{ asset('storage/'.Auth::guard('merchant')->user()->foto) }}" alt="Profile" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                        @else
                            <i class="fas fa-user-circle" style="font-size: 24px; color: #4b49ac;"></i>
                        @endif
                        <span class="ms-2">{{ Auth::guard('merchant')->user()->nama_pemilik }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="{{ route('merchant.profile') }}">
                            <i class="fas fa-user me-2"></i> Profile
                        </a></li>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePhotoModal">
                            <i class="fas fa-camera me-2"></i> Ganti Foto
                        </a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-line"></i> Statistik Laporan
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="alert alert-primary">
                                <h4>{{ $totalReports }}</h4>
                                <p>Total Laporan</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-warning">
                                <h4>{{ $pendingReports }}</h4>
                                <p>Laporan Pending</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-success">
                                <h4>{{ $completedReports }}</h4>
                                <p>Laporan Selesai</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Action Button -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="text-center">
                        <a href="{{ route('merchant.report.create') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-plus-circle"></i> Buat Laporan Kerusakan Baru
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-list"></i> Laporan Terkini
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>ID Laporan</th>
                                            <th>Status</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentReports as $index => $report)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $report->created_at->format('d/m/Y') }}</td>
                                            <td>#{{ $report->id }}</td>
                                            <td>
                                                <span class="badge {{ $report->status === 'selesai' ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $report->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('merchant.showReport', $report->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada laporan</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

    <!-- Change Photo Modal -->
    <div class="modal fade" id="changePhotoModal" tabindex="-1" aria-labelledby="changePhotoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePhotoModalLabel">Ganti Foto Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('merchant.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="foto" class="form-label">Pilih Foto Baru</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Preview:</label>
                            <div id="imagePreview" class="text-center" style="display: none;">
                                <img id="preview" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const contentArea = document.getElementById('contentArea');
            sidebar.classList.toggle('show');
        }

        // Image preview functionality
        document.getElementById('foto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');
            const previewDiv = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewDiv.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                previewDiv.style.display = 'none';
            }
        });
    </script>
</body>
</html>