<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Teknisi</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #a5b4fc;
            --primary-lighter: #e0e7ff;
            --secondary: #f43f5e;
            --secondary-light: #fda4af;
            --success: #10b981;
            --success-light: #d1fae5;
            --warning: #f59e0b;
            --warning-light: #fef3c7;
            --danger: #ef4444;
            --danger-light: #fee2e2;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
        }
        
        body { 
            background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%); 
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            color: var(--gray-700);
        }
        
        /* Header Styles */
        .header-admin {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(203, 213, 225, 0.4);
            padding: 18px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.08);
            margin-bottom: 32px;
            position: sticky;
            top: 0;
            z-index: 1020;
            margin-left: 250px;
            transition: all 0.3s ease;
        }
        
        .header-admin .admin-name {
            font-weight: 600;
            color: var(--gray-700);
        }
        
        .header-admin .badge {
            background: var(--primary);
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
            transition: all 0.3s ease;
        }
        
        .header-admin .badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.25);
        }
        
        /* Main Content Styles */
        .main-content {
            max-width: 1200px;
            margin: 30px auto 40px auto;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.1);
            padding: 40px 40px 32px 40px;
            border: 1px solid rgba(203, 213, 225, 0.5);
            transition: all 0.3s ease;
        }
        
        .main-content:hover {
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.15);
        }
        
        @media (max-width: 991px) {
            .sidebar-admin {
                position: fixed;
                left: -250px;
                transition: all 0.3s ease;
            }
            
            .sidebar-admin.show {
                left: 0;
            }
            
            .header-admin {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0 !important;
                max-width: 95%;
            }
        }
        
        @media (min-width: 992px) {
            .main-content {
                margin-left: 250px;
            }
        }
        
        /* Title and Form Styles */
        .teknisi-title { 
            font-size: 1.8rem; 
            font-weight: 700; 
            color: var(--primary); 
            margin-bottom: 30px; 
            position: relative;
            display: inline-block;
        }
        
        .teknisi-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }
        
        .form-label { 
            font-weight: 600; 
            color: var(--gray-700); 
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .form-control {
            border: 1px solid var(--gray-300);
            border-radius: 10px;
            padding: 12px 16px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
        }
        
        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        
        /* Button Styles */
        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        
        .btn-primary { 
            background: var(--primary); 
            border: none; 
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);
        }
        
        .btn-primary:hover { 
            background: var(--primary-dark); 
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(99, 102, 241, 0.25);
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        .btn-warning {
            background: var(--warning);
            border: none;
            color: white;
        }
        
        .btn-danger {
            background: var(--danger);
            border: none;
        }
        
        .btn-outline-secondary {
            border-color: var(--gray-300);
            color: var(--gray-600);
        }
        
        .btn-outline-secondary:hover {
            background: var(--gray-100);
            color: var(--gray-800);
            border-color: var(--gray-400);
        }
        
        .btn-outline-primary {
            border-color: var(--primary-light);
            color: var(--primary);
        }
        
        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Table Styles */
        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .table thead th { 
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); 
            color: #fff; 
            font-weight: 600; 
            border: none; 
            padding: 16px;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(99, 102, 241, 0.05);
        }
        
        .table td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-200);
        }
        
        /* Password Field Styles */
        .password-field { 
            font-family: monospace; 
            background-color: var(--gray-100);
            border-radius: 10px 0 0 10px !important;
            border-right: none;
        }
        
        .input-group {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .input-group .btn { 
            border-radius: 0; 
            padding: 10px 15px;
        }
        
        .input-group .btn:last-child { 
            border-top-right-radius: 10px; 
            border-bottom-right-radius: 10px; 
        }
        
        /* Alert Styles */
        .alert {
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 25px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .alert-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }
        
        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }
        
        /* Image Styles */
        img {
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border: 3px solid white;
        }
        
        /* Sidebar Additional Styles */
        .sidebar-admin {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: 250px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-right: 1px solid rgba(203, 213, 225, 0.5);
            box-shadow: 5px 0 25px rgba(99, 102, 241, 0.08);
            padding: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            height: 100vh;
            transition: all 0.3s ease;
        }
        
        .sidebar-admin .nav-link {
            color: var(--gray-700);
            font-weight: 500;
            padding: 12px 20px;
            font-size: 0.95rem;
            border-radius: 10px;
            margin: 4px 0;
            transition: all 0.2s ease;
        }
        
        .sidebar-admin .nav-link.active, .sidebar-admin .nav-link:hover {
            background: var(--primary-lighter);
            color: var(--primary);
        }
        
        .sidebar-admin .nav-link.active {
            font-weight: 600;
        }
        
        .sidebar-admin .nav-link.text-danger:hover {
            background: var(--danger-light);
            color: var(--danger);
        }
        
        .sidebar-title {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--gray-800);
        }
        
        .logo-circle {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
        }
        
        .user-profile {
            background: var(--gray-100);
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .user-profile:hover {
            background: var(--gray-200);
        }
        
        .badge.bg-primary-light {
            background-color: var(--primary-lighter);
            color: var(--primary);
            font-weight: 500;
        }
        
        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: var(--gray-100);
            color: var(--gray-600);
            border: 1px solid var(--gray-200);
            transition: all 0.2s ease;
        }
        
        .btn-icon:hover {
            background: var(--gray-200);
            color: var(--gray-800);
        }
        
        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid var(--gray-200);
        }
        
        /* Avatar Styles */
        .avatar-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }
        
        /* Card Styles */
        .card {
            border-radius: 15px;
            border: 1px solid rgba(203, 213, 225, 0.5);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .card-header {
            border-bottom: 1px solid var(--gray-200);
        }
        
        .card-footer {
            border-top: 1px solid var(--gray-200);
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInLeft {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .main-content {
            animation: fadeIn 0.5s ease-out;
        }
        
        .sidebar-admin .nav-link {
            animation: slideInLeft 0.3s ease-out;
            animation-fill-mode: both;
        }
        
        .sidebar-admin .nav-link:nth-child(1) { animation-delay: 0.1s; }
        .sidebar-admin .nav-link:nth-child(2) { animation-delay: 0.15s; }
        .sidebar-admin .nav-link:nth-child(3) { animation-delay: 0.2s; }
        .sidebar-admin .nav-link:nth-child(4) { animation-delay: 0.25s; }
        .sidebar-admin .nav-link:nth-child(5) { animation-delay: 0.3s; }
        .sidebar-admin .nav-link:nth-child(6) { animation-delay: 0.35s; }
    </style>
</head>
<body>
    @include('admin.sidebar')
    <div class="header-admin">
        <div class="d-flex align-items-center">
            <div>
                <h5 class="mb-0 admin-name">Halo, {{ $admin->nama }}</h5>
                <div class="text-muted small">Selamat datang kembali</div>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <div class="dropdown me-3">
                <button class="btn btn-icon position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell"></i>
                    @if($admin->unreadNotifications->count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $admin->unreadNotifications->count() }}</span>
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                    <li><h6 class="dropdown-header">Notifikasi</h6></li>
                    @forelse($admin->unreadNotifications as $notification)
                        <li><a class="dropdown-item" href="{{ $notification->data['url'] }}?notification_id={{ $notification->id }}">{{ $notification->data['message'] }}</a></li>
                    @empty
                        <li><span class="dropdown-item">Tidak ada notifikasi baru</span></li>
                    @endforelse
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('admin.notifications.markAllAsRead') }}">Tandai semua sudah dibaca</a></li>
                </ul>
            </div>
            <div><span class="badge bg-primary">Admin Panel</span></div>
        </div>
    </div>
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="teknisi-title">Manajemen Teknisi</div>
            <div class="d-flex">
                <button type="button" class="btn btn-outline-primary me-2" id="refreshTable">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
                <button type="button" class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#formTeknisi">
                    <i class="fas fa-plus me-1"></i> Tambah Teknisi
                </button>
            </div>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        
        <div class="card mb-5 shadow-sm collapse show" id="formTeknisi">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Tambah Teknisi Baru</h5>
            </div>
            <div class="card-body p-4">
                <form method="post" action="{{ route('admin.teknisi.tambah') }}" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Teknisi" required>
                                <label for="nama">Nama Teknisi</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                <label for="email">Email</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="No HP" required>
                                <label for="no_hp">No HP</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required minlength="6">
                                <label for="password">Password</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="foto" class="form-label"><i class="fas fa-image me-1"></i>Foto Profil</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <div class="form-text">Format: JPG, PNG. Max: 2MB</div>
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end mt-4">
                            <button type="reset" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Tambah Teknisi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Daftar Teknisi</h5>
                <div class="input-group" style="width: 250px;">
                    <input type="text" class="form-control" id="searchTeknisi" placeholder="Cari teknisi...">
                    <button class="btn btn-outline-primary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="10%">Foto</th>
                                <th width="15%">Nama</th>
                                <th width="15%">Email</th>
                                <th width="10%">No HP</th>
                                <th width="25%">Password</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teknisis as $i => $teknisi)
                            <tr>
                                <td class="row-number">{{ $i+1 }}</td>
                                <td>
                                    <div class="avatar-wrapper">
                                        @if($teknisi->foto)
                                            <img src="{{ asset('storage/'.$teknisi->foto) }}" alt="Foto {{ $teknisi->nama }}" width="50" height="50" class="avatar">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $teknisi->nama }}</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-envelope text-primary me-2"></i>
                                        <span>{{ $teknisi->email }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-phone text-success me-2"></i>
                                        <span>{{ $teknisi->no_hp }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="password" class="form-control password-field" id="password-{{ $teknisi->id }}" value="{{ $teknisi->password_plain ?? 'Belum diset' }}" readonly>
                                        <button class="btn btn-outline-primary toggle-password" type="button" data-target="password-{{ $teknisi->id }}" title="Lihat Password" style="cursor:pointer">
                                            <i class="fas fa-eye" style="pointer-events:none"></i>
                                        </button>
                                        <button class="btn btn-outline-primary copy-password" type="button" data-password="{{ $teknisi->password_plain ?? 'Belum diset' }}" title="Salin Password" style="cursor:pointer">
                                            <i class="fas fa-copy" style="pointer-events:none"></i>
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-info btn-sm edit-teknisi" data-id="{{ $teknisi->id }}" data-nama="{{ $teknisi->nama }}" data-email="{{ $teknisi->email }}" data-no_hp="{{ $teknisi->no_hp }}" data-foto="{{ $teknisi->foto }}" title="Edit Teknisi" style="cursor:pointer">
                                            <i class="fas fa-edit me-1" style="pointer-events:none"></i> Edit
                                        </button>
                                        <button class="btn btn-warning btn-sm reset-password" data-id="{{ $teknisi->id }}" data-email="{{ $teknisi->email }}" title="Reset Password" style="cursor:pointer">
                                            <i class="fas fa-key me-1" style="pointer-events:none"></i> Reset
                                        </button>
                                        <button class="btn btn-danger btn-sm delete-teknisi" data-id="{{ $teknisi->id }}" data-nama="{{ $teknisi->nama }}" data-email="{{ $teknisi->email }}" title="Hapus Teknisi" style="cursor:pointer">
                                            <i class="fas fa-trash me-1" style="pointer-events:none"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center">Belum ada teknisi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
                <div class="text-muted small">Menampilkan {{ count($teknisis) }} teknisi</div>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Edit Teknisi Modal -->
    <div class="modal fade" id="editTeknisiModal" tabindex="-1" aria-labelledby="editTeknisiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTeknisiModalLabel">
                        <i class="fas fa-edit me-2"></i>Edit Data Teknisi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editTeknisiForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="edit_teknisi_id" name="id">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_nama" class="form-label">Nama Teknisi</label>
                                    <input type="text" class="form-control" id="edit_nama" name="nama" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="edit_email" name="email" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_no_hp" class="form-label">No HP</label>
                                    <input type="text" class="form-control" id="edit_no_hp" name="no_hp" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_foto" class="form-label">Foto Profil</label>
                                    <input type="file" class="form-control" id="edit_foto" name="foto" accept="image/*">
                                    <div class="form-text">Format: JPG, PNG. Max: 2MB</div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <div id="current_foto_preview" class="text-center">
                                <img id="current_foto_img" src="" alt="Foto Profil" style="max-width: 150px; max-height: 150px; border-radius: 8px;" class="d-none">
                                <div id="no_foto_message" class="text-muted">Belum ada foto</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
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
            
            // Search functionality
            $('#searchTeknisi').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('table tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
            
            // Refresh table button
            $('#refreshTable').on('click', function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(function() {
                    location.reload();
                }, 500);
            });

            // Open Edit Modal
            $(document).on('click', '.edit-teknisi', function() {
                var $btn = $(this);
                $('#edit_teknisi_id').val($btn.data('id'));
                $('#edit_nama').val($btn.data('nama'));
                $('#edit_email').val($btn.data('email'));
                $('#edit_no_hp').val($btn.data('no_hp'));

                var foto = $btn.data('foto');
                if (foto) {
                    $('#current_foto_img').attr('src', '/storage/' + foto).removeClass('d-none');
                    $('#no_foto_message').addClass('d-none');
                } else {
                    $('#current_foto_img').addClass('d-none');
                    $('#no_foto_message').removeClass('d-none');
                }

                var modal = new bootstrap.Modal(document.getElementById('editTeknisiModal'));
                modal.show();
            });

            // Submit edit form via AJAX
            $('#editTeknisiForm').on('submit', function(e) {
                e.preventDefault();
                var teknisiId = $('#edit_teknisi_id').val();
                var formData = new FormData(this);

                $.ajax({
                    url: '/admin/teknisi/' + teknisiId + '/edit',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(resp) {
                        if (resp.success) {
                            location.reload();
                        } else {
                            alert(resp.message || 'Gagal menyimpan data');
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal menyimpan: ' + (xhr.responseJSON?.message || xhr.statusText));
                    }
                });
            });
            
            // Form validation
            (function () {
                'use strict'
                var forms = document.querySelectorAll('.needs-validation')
                Array.prototype.slice.call(forms).forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            })();
            
            // Add global click event listeners using jQuery
            // Handle toggle password button clicks
            $(document).on('click', '.toggle-password', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Toggle password clicked via jQuery');
                togglePassword(this);
            });
            
            // Handle copy password button clicks
            $(document).on('click', '.copy-password', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Copy password clicked via jQuery');
                copyPassword(this);
            });
            
            // Handle reset password button clicks
            $(document).on('click', '.reset-password', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Reset password clicked via jQuery');
                resetPassword(this);
            });
            
            // Handle delete teknisi button clicks
            $(document).on('click', '.delete-teknisi', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Delete teknisi clicked via jQuery');
                deleteTeknisi(this);
            });
            
            // Custom toast notification
            window.showToast = function(title, message, type) {
                // Create toast container if it doesn't exist
                if ($('#toastContainer').length === 0) {
                    $('body').append('<div id="toastContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>');
                }
                
                // Create a unique ID for this toast
                var toastId = 'toast-' + Date.now();
                
                // Create the toast HTML
                var toast = `
                    <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0 mb-3" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <strong>${title}</strong>: ${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                `;
                
                // Add the toast to the container
                $('#toastContainer').append(toast);
                
                // Initialize and show the toast
                var toastEl = document.getElementById(toastId);
                var bsToast = new bootstrap.Toast(toastEl, {
                    autohide: true,
                    delay: 3000
                });
                bsToast.show();
                
                // Remove the toast after it's hidden
                $(toastEl).on('hidden.bs.toast', function() {
                    $(this).remove();
                });
            }
            
            // Custom confirm dialog
            window.showConfirmDialog = function(title, message, callback) {
                // Create modal container if it doesn't exist
                if ($('#confirmModal').length > 0) {
                    $('#confirmModal').remove();
                }
                
                // Create the modal HTML
                var modal = `
                    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title" id="confirmModalLabel">${title}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    ${message}
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="button" class="btn btn-primary" id="confirmModalYes">Ya, Lanjutkan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Add the modal to the body
                $('body').append(modal);
                
                // Initialize the modal
                var confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
                confirmModal.show();
                
                // Handle the confirm button click
                $('#confirmModalYes').on('click', function() {
                    confirmModal.hide();
                    if (typeof callback === 'function') {
                        callback();
                    }
                });
                
                // Remove the modal after it's hidden
                $('#confirmModal').on('hidden.bs.modal', function() {
                    $(this).remove();
                });
            }
        });
        
        // Toggle password visibility function using jQuery
        function togglePassword(button) {
            console.log('Toggle password clicked', button);
            var $button = $(button);
            var targetId = $button.data('target');
            console.log('Target ID:', targetId);
            var $passwordField = $('#' + targetId);
            console.log('Password field found:', $passwordField.length > 0);
            
            if ($passwordField.length === 0) {
                console.error('Password field not found with ID:', targetId);
                return;
            }
            
            var $icon = $button.find('i');
            console.log('Current password type:', $passwordField.attr('type'));
            
            try {
                if ($passwordField.attr('type') === 'password') {
                    $passwordField.attr('type', 'text');
                    if ($icon.length > 0) {
                        $icon.removeClass('fa-eye').addClass('fa-eye-slash');
                    }
                    console.log('Changed to text');
                } else {
                    $passwordField.attr('type', 'password');
                    if ($icon.length > 0) {
                        $icon.removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                    console.log('Changed to password');
                }
            } catch (error) {
                console.error('Error toggling password:', error);
            }
        }

        // Copy password to clipboard - using jQuery
        function copyPassword(button) {
            console.log('Copy password clicked', button);
            var $button = $(button);
            var password = $button.data('password');
            console.log('Password to copy:', password ? '***' : 'undefined');
            
            if (!password) {
                console.error('No password data found');
                return;
            }
            
            try {
                navigator.clipboard.writeText(password)
                    .then(function() {
                        console.log('Password copied successfully');
                        // Show success message with toast instead of alert
                        window.showToast('Success', 'Password berhasil disalin!', 'success');
                        
                        // Visual feedback on button
                        var originalText = $button.html();
                        $button.html('<i class="fas fa-check"></i>');
                        $button.removeClass('btn-outline-primary').addClass('btn-success');
                        
                        setTimeout(function() {
                            $button.html(originalText);
                            $button.removeClass('btn-success').addClass('btn-outline-primary');
                        }, 2000);
                    })
                    .catch(function(error) {
                        console.error('Error copying to clipboard:', error);
                        window.showToast('Error', 'Gagal menyalin password: ' + error.message, 'danger');
                    });
            } catch (error) {
                console.error('Error in copy function:', error);
                window.showToast('Error', 'Gagal menyalin password', 'danger');
            }
        }

        // Reset password functionality - using jQuery with custom confirm dialog
        function resetPassword(button) {
            var $button = $(button);
            var teknisiId = $button.data('id');
            var email = $button.data('email');
            var newPassword = 'password123'; // Default password
            
            window.showConfirmDialog(
                'Reset Password',
                `Reset password untuk ${email} menjadi "${newPassword}"?`,
                function() {
                    // Make AJAX call to reset password using jQuery
                    $.ajax({
                        url: `/admin/teknisi/${teknisiId}/reset-password`,
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        contentType: 'application/json',
                        data: JSON.stringify({ password: newPassword }),
                        success: function(data) {
                            if (data.success) {
                                var $passwordField = $(`#password-${teknisiId}`);
                                $passwordField.val(newPassword);
                                
                                // Update copy button data
                                var $copyButton = $passwordField.parent().find('.copy-password');
                                $copyButton.data('password', newPassword);
                        
                                // Show success message with toast
                                window.showToast('Success', 'Password berhasil direset!', 'success');
                                
                                // Visual feedback on button
                                $button.html('<i class="fas fa-check"></i>');
                                $button.removeClass('btn-warning').addClass('btn-success');
                                
                                setTimeout(function() {
                                    $button.html('<i class="fas fa-key me-1"></i> Reset');
                                    $button.removeClass('btn-success').addClass('btn-warning');
                                }, 3000);
                            }
                        },
                        error: function(xhr, status, error) {
                            window.showToast('Error', 'Error: ' + error, 'danger');
                        }
                    });
                }
            );
        }

        // Delete teknisi functionality - using jQuery with custom confirm dialog
        function deleteTeknisi(button) {
            var $button = $(button);
            var teknisiId = $button.data('id');
            var nama = $button.data('nama');
            var email = $button.data('email');
            
            window.showConfirmDialog(
                'Hapus Teknisi',
                `Yakin ingin menghapus teknisi "${nama}" (${email})?<br><br><strong class="text-danger">Perhatian:</strong> Teknisi yang sedang bertugas tidak bisa dihapus.`,
                function() {
                    // Make AJAX call to delete teknisi using jQuery
                    $.ajax({
                        url: `/admin/teknisi/${teknisiId}/hapus`,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        contentType: 'application/json',
                        success: function(data) {
                            if (data.success) {
                                // Show success message with toast
                                window.showToast('Success', 'Teknisi berhasil dihapus!', 'success');
                                
                                // Visual feedback and remove row
                                $button.html('<i class="fas fa-check"></i>');
                                $button.removeClass('btn-danger').addClass('btn-success');
                                
                                // Remove the row after 1 second
                                setTimeout(function() {
                                    $button.closest('tr').fadeOut(300, function() {
                                        $(this).remove();
                                        // Update row numbers
                                        updateRowNumbers();
                                    });
                                }, 1000);
                            } else {
                                window.showToast('Warning', 'Gagal menghapus teknisi: ' + data.message, 'warning');
                            }
                        },
                        error: function(xhr, status, error) {
                            window.showToast('Error', 'Error: ' + error, 'danger');
                        }
                    });
                }
            );
        }

        // Function to update row numbers after deletion - using jQuery
        function updateRowNumbers() {
            $('tbody tr').each(function(index) {
                $(this).find('td:first-child').text(index + 1);
            });
        }
    </script>
</body>
</html>