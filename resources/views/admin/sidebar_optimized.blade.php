<div class="sidebar-admin">
    <div class="sidebar-title px-3">Admin Panel</div>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </a>
        <a class="nav-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}" href="{{ route('admin.laporan') }}">
            <i class="fas fa-clipboard-list me-2"></i>Manajemen Laporan
        </a>
        <a class="nav-link {{ request()->routeIs('admin.teknisi*') ? 'active' : '' }}" href="{{ route('admin.teknisi') }}">
            <i class="fas fa-users me-2"></i>Manajemen Teknisi
        </a>
        <a class="nav-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}" href="{{ route('admin.profile') }}">
            <i class="fas fa-user me-2"></i>Profile
        </a>
        <hr class="my-3">
        <a class="nav-link text-danger" href="{{ route('admin.logout') }}">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </a>
    </nav>
</div> 