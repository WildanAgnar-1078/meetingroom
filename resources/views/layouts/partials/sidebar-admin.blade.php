<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.rooms.index') }}">
            <i class="bi bi-building me-2"></i> Ruangan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.bookings.index') }}">
            <i class="bi bi-calendar-event me-2"></i> Booking
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people me-2"></i> Users
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.facilities.index') }}">
            <i class="bi bi-box-seam me-2"></i> Fasilitas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.reports.index') }}">
            <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan
        </a>
    </li>
</ul>