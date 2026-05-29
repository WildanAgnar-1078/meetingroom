<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('user.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('user.rooms') }}">
            <i class="bi bi-building me-2"></i> Ruangan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('user.bookings.index') }}">
            <i class="bi bi-calendar-event me-2"></i> Booking Saya
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('user.notifications') }}">
            <i class="bi bi-bell me-2"></i> Notifikasi
        </a>
    </li>
</ul>