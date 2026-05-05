{{-- ==== STYLE ==== --}}
<style>
    .sidebar-admin {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: 220px; /* Reduced width */
        background: #fff;
        border-right: 1px solid #e0e0e0; /* Softer border */
        box-shadow: 4px 0 24px rgba(0,0,0,0.05); /* Softer shadow */
        z-index: 1040;
        display: flex;
        flex-direction: column;
        height: 100vh;
        overflow-y: auto;
        transform: translateX(0);
        transition: transform 0.3s ease;
        padding: 0.75rem 0;
    }

    .sidebar-admin::-webkit-scrollbar {
        width: 5px;
    }
    .sidebar-admin::-webkit-scrollbar-thumb {
        background-color: #d1d1d1;
        border-radius: 10px;
    }

    @media (max-width: 991px) {
        .sidebar-admin {
            transform: translateX(-100%);
        }
        .sidebar-admin.open {
            transform: translateX(0);
        }
    }

    
    .sidebar-header {
        padding: 1rem; 
        display: flex; 
        align-items: center; 
        gap: 12px; 
        border-bottom: 1px solid #e9ecef;
        min-height: 80px;
        flex-shrink: 0;
        background: linear-gradient(135deg, #4b49ac 0%, #5b59bc 100%);
        color: white;
        position: relative;
        z-index: 10;
    }

    .user-profile-section {
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
    } 

    .sidebar-logo { 
        width: 45px; 
        height: 45px; 
        flex-shrink: 0; 
        display: flex; 
        align-items: center; 
        justify-content: center;
        min-width: 45px;
        background: white;
        border-radius: 8px;
        padding: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    } 

    .sidebar-logo img { 
        width: 100%; 
        height: 100%; 
        object-fit: contain;
    }
    .sidebar-title-wrapper {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 100%;
    }
    .sidebar-title-wrapper .sidebar-title {
        font-weight: 700;
        font-size: 1.2rem;
        color: white !important;
        line-height: 1.2;
        margin: 0;
        white-space: nowrap;
        overflow: visible;
        text-overflow: ellipsis;
        text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        background: rgba(255,0,0,0.1); /* Debug background */
    }
    .sidebar-title-wrapper .sidebar-subtitle {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.9) !important;
        margin: 0;
        white-space: nowrap;
        overflow: visible;
        text-overflow: ellipsis;
        font-weight: 400;
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        background: rgba(0,255,0,0.1); /* Debug background */
    }

    .user-profile-section {
        background-color: #f7f7f9;
        margin: 1rem;
        border-radius: 10px;
        padding: 0.75rem;
        flex-shrink: 0; /* Mencegah shrinking */
        min-height: 60px; /* Fixed height untuk konsistensi */
    }
    .user-profile-section .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .user-profile-section .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .user-profile-section .user-info .user-name {
        font-weight: 600;
        color: #333;
        font-size: 0.9rem;
    }
    .user-profile-section .user-info .user-role {
        font-size: 0.75rem;
        color: #555;
        background-color: #e0e7ff;
        color: #4b49ac;
        padding: 2px 6px;
        border-radius: 6px;
        font-weight: 500;
    }

    .menu-section {
        flex: 1;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }
    
    .sidebar-footer {
        flex-shrink: 0;
        border-top: 1px solid #f0f0f0;
        background: #fff;
    }
    
    .sidebar-admin .nav {
        padding: 0 1rem;
        flex: 1;
    }
    .sidebar-admin .nav-link {
        color: #555;
        font-weight: 500; /* Regular weight */
        font-size: 0.9rem;
        padding: 10px 15px;
        border-radius: 8px; /* Consistent rounding */
        margin-bottom: 4px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 12px;
        border-left: none; /* Removed left border */
    }
    .sidebar-admin .nav-link i {
        font-size: 1rem;
        width: 18px;
        text-align: center;
    }

    .sidebar-admin .nav-link.active,
    .sidebar-admin .nav-link:hover {
        background: #4b49ac;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(75,73,172,0.2);
    }

    .sidebar-admin .nav-link.text-danger:hover {
        background-color: #e74c3c;
        color: #fff;
    }

    .sidebar-overlay { 
        position: fixed; 
        inset: 0; 
        background: rgba(0,0,0,0.4); 
        z-index: 1039; 
        display: none; 
    } 
    .sidebar-overlay.active { 
        display: block; 
    } 

    .toggle-sidebar-btn { 
        position: fixed; 
        top: 1rem; 
        left: 1rem; 
        z-index: 1050; 
        background-color: #ffffff; 
        border: 1px solid #ccc; 
        border-radius: 6px; 
        padding: 8px 10px; 
        box-shadow: 0 2px 6px rgba(0,0,0,0.1); 
        transition: all 0.3s ease; 
        display: none; /* Hidden by default on desktop */
    }
    
    /* Desktop: Position toggle button outside sidebar area */
    @media (min-width: 992px) {
        .toggle-sidebar-btn {
            left: 230px; /* Position outside sidebar */
        }
        
        .sidebar-admin.collapsed + .toggle-sidebar-btn {
            left: 1rem; /* Position at edge when sidebar collapsed */
        }
    }
    
    .toggle-sidebar-btn:hover { 
        background-color: #f0f0f0; 
    }

    .sidebar-admin.collapsed { 
        transform: translateX(-100%); 
    }

    /* Mobile enhancement untuk tombol toggle */
    @media (max-width: 991px) {        
        .toggle-sidebar-btn {
            padding: 12px 16px;
            font-size: 1.1rem;
            min-height: 48px;
            min-width: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .toggle-sidebar-btn i {
            font-size: 1.3rem;
        }
    }
    
    /* Desktop: Show toggle button only when sidebar is collapsed */
    @media (min-width: 992px) {
        .sidebar-admin.collapsed + .toggle-sidebar-btn {
            display: block;
        }
    }

</style>


{{-- ==== SIDEBAR ==== --}}
<nav id="sidebarAdmin" class="sidebar-admin">
    <!-- Fixed Header Section -->
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="{{ asset('img/logo bsi.png') }}" alt="Logo" style="max-width: 100%; height: auto;">
        </div>
        <div class="sidebar-title-wrapper">
            <div class="sidebar-title" style="color: white !important; font-size: 1.2rem !important; font-weight: bold !important;">MONIEDC</div>
            <div class="sidebar-subtitle" style="color: rgba(255,255,255,0.9) !important; font-size: 0.8rem !important;">Monitoring EDC BSI</div>
        </div>
    </div>

    <!-- Fixed User Profile Section -->
    <div class="user-profile-section">
        <div class="avatar">
            @if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->foto)
                <img src="{{ asset('storage/' . auth()->guard('admin')->user()->foto) }}" alt="Admin Photo">
            @else
                <div style="width: 100%; height: 100%; background-color: #4b49ac; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                    {{ strtoupper(substr(auth()->guard('admin')->user()->nama ?? 'A', 0, 1)) }}
                </div>
            @endif
        </div>
        <div class="user-info">
            <div class="user-name text-truncate">{{ auth()->guard('admin')->user()->nama ?? 'Admin' }}</div>
            <div class="user-role">Administrator</div>
        </div>
    </div>

    <!-- Scrollable Menu Section -->
    <div class="menu-section">
        <div class="px-3 mb-1 text-uppercase small fw-bold text-muted" style="font-size: 0.7rem;">Menu Utama</div>
        <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="/admin/dashboard">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/laporan') ? 'active' : '' }}" href="/admin/laporan">
                <i class="fas fa-file-alt"></i> <span>Daftar Laporan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/penugasan') ? 'active' : '' }}" href="{{ route('admin.penugasan') }}">
                <i class="fas fa-tasks"></i> <span>Penugasan Teknisi</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/riwayat') ? 'active' : '' }}" href="{{ route('admin.riwayat') }}">
                <i class="fas fa-history"></i> <span>Riwayat Laporan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/teknisi') ? 'active' : '' }}" href="{{ route('admin.teknisi') }}">
                <i class="fas fa-users-cog"></i> <span>Manajemen Teknisi</span>
            </a>
        </li>
                        <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/merchants') && !Request::is('admin/merchants/approved') ? 'active' : '' }}" href="{{ route('admin.merchants.index') }}">
                        <i class="fas fa-store"></i> <span>Approval Merchant</span>
                        @php
                            $pendingCount = \App\Models\Merchant::whereIn('status', ['pending', 'rejected'])->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="badge bg-warning text-dark ms-auto" style="font-size: 0.7rem; padding: 0.25rem 0.5rem;">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </li>



        </ul>

        <div class="px-3 mt-3 mb-1 text-uppercase small fw-bold text-muted" style="font-size: 0.7rem;">Pengaturan</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/profile') ? 'active' : '' }}" href="{{ route('admin.profile') }}">
                    <i class="fas fa-user-circle"></i> <span>Profil Saya</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="/admin/logout">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Fixed Footer Section -->
    <div class="sidebar-footer mt-auto p-2">
        <div class="small text-muted" style="font-size: 0.7rem;">v1.0.0</div>
    </div>
</nav>

<button id="sidebarToggle" class="btn btn-light toggle-sidebar-btn">
     <i class="fas fa-bars"></i> 
</button>

<div id="sidebarOverlay" class="sidebar-overlay"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebarAdmin');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');
    const mainContent = document.querySelector('.main-content');
    
    if (toggleBtn && sidebar && overlay) {
        // Toggle collapsed class untuk desktop view
        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth >= 992) {
                // Desktop mode: toggle collapsed
                sidebar.classList.toggle('collapsed');
                
                // Adjust main content margin
                if (mainContent) {
                    if (sidebar.classList.contains('collapsed')) {
                        mainContent.style.marginLeft = '0';
                    } else {
                        mainContent.style.marginLeft = '220px';
                    }
                }
                
                // Jika sidebar collapsed, pastikan overlay tidak aktif
                if (sidebar.classList.contains('collapsed')) {
                    overlay.classList.remove('active');
                }
            } else {
                // Mobile mode: toggle open class dengan overlay
                sidebar.classList.toggle('open');
                overlay.classList.toggle('active');
            }
        });
        
        // Tutup saat overlay diklik
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            sidebar.classList.remove('collapsed');
            overlay.classList.remove('active');
            
            // Reset main content margin
            if (mainContent && window.innerWidth >= 992) {
                mainContent.style.marginLeft = '220px';
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                if (mainContent) {
                    mainContent.style.marginLeft = sidebar.classList.contains('collapsed') ? '0' : '220px';
                }
            }
        });
    }
});
</script>
