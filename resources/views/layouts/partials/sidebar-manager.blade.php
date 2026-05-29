<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('manager.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('manager.bookings.index') }}">
            <i class="bi bi-calendar-event me-2"></i> Semua Booking
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('manager.bookings.pending') }}">
            <i class="bi bi-hourglass-split me-2"></i> Prioritas Tinggi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('manager.schedule') }}">
            <i class="bi bi-calendar-week me-2"></i> Jadwal Ruangan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('manager.statistics') }}">
            <i class="bi bi-graph-up me-2"></i> Statistik
        </a>
    </li>
</ul>