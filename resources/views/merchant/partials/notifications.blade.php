<div class="dropdown">
    <a href="#" class="text-reset me-3 dropdown-toggle hidden-arrow" id="navbarDropdownMenuLink" role="button"
        data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-bell"></i>
        @if (Auth::guard('merchant')->user()->unreadNotifications->count())
            <span class="badge rounded-pill badge-notification bg-danger">{{ Auth::guard('merchant')->user()->unreadNotifications->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
        @forelse (Auth::guard('merchant')->user()->unreadNotifications as $notification)
            <li>
                <a class="dropdown-item" href="{{ $notification->data['url'] }}?notification_id={{ $notification->id }}">{{ $notification->data['message'] }}</a>
            </li>
        @empty
            <li><a class="dropdown-item" href="#">Tidak ada notifikasi baru</a></li>
        @endforelse
        <li>
            <hr class="dropdown-divider">
        </li>
        <li>
            <a class="dropdown-item text-center" href="{{ route('merchant.notifications.markAllAsRead') }}">Tandai semua sudah dibaca</a>
        </li>
    </ul>
</div>