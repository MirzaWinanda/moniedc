<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/notification-toast.css') }}">
    @stack('head-scripts')
    <style>
        body { background: #f4f7fa; font-family: 'Poppins', sans-serif; }
        .sidebar-admin { position: fixed; top: 0; left: 0; bottom: 0; width: 230px; background: #fff; border-right: 2px solid #e0e0e0; box-shadow: 2px 0 12px rgba(75,73,172,0.07); padding: 32px 0 0 0; z-index: 1040; transition: transform 0.3s; }
        .sidebar-admin .nav-link { color: #4b49ac; font-weight: 500; padding: 14px 32px; font-size: 1.08rem; border-radius: 0 24px 24px 0; margin-bottom: 6px; transition: background 0.2s, color 0.2s; }
        .sidebar-admin .nav-link.active, .sidebar-admin .nav-link:hover { background: #4b49ac; color: #fff; }
        .sidebar-admin .sidebar-title { font-weight: 700; font-size: 1.3rem; color: #4b49ac; margin-bottom: 32px; text-align: center; }
        .sidebar-overlay { display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.18); z-index: 1039; }
        .sidebar-toggle-btn { display: none; background: none; border: none; font-size: 1.8rem; color: #4b49ac; margin-right: 18px; }
        @media (max-width: 991px) {
            .sidebar-admin { transform: translateX(-100%); width: 200px; }
            .sidebar-admin.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .sidebar-toggle-btn { display: inline-block; }
            .main-content { margin-left: 0 !important; }
        }
        
        /* Desktop: Ensure toggle button doesn't interfere */
        @media (min-width: 992px) {
            .main-content { 
                margin-left: 220px; 
                transition: margin-left 0.3s ease;
            }
            
            .sidebar-admin.collapsed + .main-content {
                margin-left: 0;
            }
        }
        @media (min-width: 992px) {
            .main-content { margin-left: 220px; }
        }
        .header-admin { background: #fff; border-bottom: 2px solid #e0e0e0; padding: 20px 30px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 12px rgba(75,73,172,0.07); margin-bottom: 32px; position: sticky; top: 0; z-index: 1020; }
        .header-admin .admin-name { font-weight: 700; font-size: 1.2rem; }
    </style>
    @stack('styles')
</head>
<body>
    @include('admin.sidebar')

    <div class="main-content">
        <div class="header-admin">
    <div class="admin-name">Halo, {{ Auth::guard('admin')->user()->nama }} (Admin)</div>
    <div class="d-flex align-items-center">
        @include('admin.partials.notifications')
        <span class="badge bg-primary ms-3">Admin Panel</span>
    </div>
</div>

        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/audio-generator.js') }}"></script>
    <script src="{{ asset('js/notification-audio.js') }}"></script>
    <script src="{{ asset('js/test-audio.js') }}"></script>
    <script>
        $(document).ready(function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>
    @stack('scripts')
</body>
</html>