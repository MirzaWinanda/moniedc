<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Request::routeIs('teknisi.dashboard') ? 'active' : '' }}" aria-current="page" href="{{ route('teknisi.dashboard') }}">
                    <span data-feather="home"></span>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::routeIs('teknisi.profile') ? 'active' : '' }}" href="{{ route('teknisi.profile') }}">
                    <span data-feather="user"></span>
                    Profil
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('teknisi.logout') }}">
                    <span data-feather="log-out"></span>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</nav>