<div class="dropdown">
    <a href="#" class="text-reset me-3 dropdown-toggle hidden-arrow" id="navbarDropdownMenuLink" role="button"
        data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-bell"></i>
        @if (Auth::guard('admin')->user()->unreadNotifications->count())
            <span class="badge rounded-pill badge-notification bg-danger">
                {{ Auth::guard('admin')->user()->unreadNotifications->count() }}
            </span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
        @forelse (Auth::guard('admin')->user()->unreadNotifications as $notification)
            <li>
                <a class="dropdown-item" href="{{ $notification->data['url'] }}?notification_id={{ $notification->id }}">
                    {{ $notification->data['message'] }}
                </a>
            </li>
        @empty
            <li><a class="dropdown-item" href="#">Tidak ada notifikasi baru</a></li>
        @endforelse
        <li>
            <hr class="dropdown-divider">
        </li>
        <li>
            <a class="dropdown-item text-center" href="{{ route('admin.notifications.markAllAsRead') }}">
                Tandai semua sudah dibaca
            </a>
        </li>
    </ul>
</div>

<style>
    .swal2-toast-modern.swal2-toast {
        box-shadow: 0 0 1rem rgba(0,0,0,.15) !important;
        border-radius: 0.5rem !important;
        background: #fff !important;
        padding: 1rem !important;
    }
    .swal2-toast-modern .swal2-title {
        color: #333 !important;
        font-size: 1rem !important;
        font-weight: 500 !important;
    }
    .swal2-toast-modern .swal2-timer-progress-bar {
        background: #6259ca !important;
    }
</style>

<audio id="notification-sound" src="{{ asset('audio/notification.mp3') }}" preload="auto"></audio>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Notification system initialized.');

    // Cek langsung saat halaman dimuat
    checkNewNotifications();

    // Cek setiap 10 detik
    setInterval(checkNewNotifications, 10000);
});

// ✅ FUNGSI PENGECEKAN NOTIFIKASI
function checkNewNotifications() {
    console.log('Checking for new notifications...');

    fetch('{{ route("admin.notifications.fetch") }}')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.hasNewNotifications && data.latestNotification) {
                showToastMessage(data.latestNotification.message, 'info');
                document.getElementById('notification-sound').play();

                // Optional: Update notification bell icon count
                const badge = document.querySelector('.badge-notification');
                if (badge) {
                    badge.textContent = data.unreadCount;
                    badge.style.display = 'inline';
                } else if (data.unreadCount > 0) {
                    // If badge doesn't exist, create it
                    const bellIcon = document.querySelector('.fa-bell');
                    if(bellIcon){
                        const newBadge = document.createElement('span');
                        newBadge.className = 'badge rounded-pill badge-notification bg-danger';
                        newBadge.textContent = data.unreadCount;
                        bellIcon.parentNode.appendChild(newBadge);
                    }
                }
            }
        })
        .catch(error => {
            console.error('Gagal mengambil notifikasi:', error);
        });
}

// ✅ TOAST MESSAGE MODERN
function showToastMessage(message, type = 'info') {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: type,
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        },
        customClass: {
            popup: 'swal2-toast-modern'
        }
    });
}
</script>