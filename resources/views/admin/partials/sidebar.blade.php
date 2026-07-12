<aside class="sidebar">

    <!-- Logo -->
    <div>

        <div class="logo">

            <div class="logo-icon">
                <i class="bi bi-buildings-fill"></i>
            </div>

            <div class="logo-text">
                <h3>Hotel Admin</h3>
                <small>Booking Management</small>
            </div>

        </div>

        <div class="menu-title">
            MAIN MENU
        </div>

        <ul class="menu">

            <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

    <a href="{{ route('admin.dashboard') }}">

        <i class="bi bi-grid-fill"></i>

        <span>Dashboard</span>

    </a>

</li>

            <li class="{{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">

                <a href="{{ route('admin.rooms.index') }}">

                    <i class="bi bi-door-open-fill"></i>

                    <span>Data Kamar</span>

                </a>

            </li>

            <li class="{{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">

                <a href="{{ route('admin.reservations.index') }}">

                <i class="bi bi-calendar-check-fill"></i>

                    <span>Reservasi</span>

                </a>

            </li>

            <li class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">

            <a href="{{ route('admin.payments.index') }}">

                <i class="bi bi-credit-card-fill"></i>

                <span>Pembayaran</span>

            </a>

        </li>

            <li class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">

            <a href="{{ route('admin.customers.index') }}">

            <i class="bi bi-people-fill"></i>

            <span>Pelanggan</span>

            </a>

            </li>

            <li class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">

    <a href="{{ route('admin.reports.index') }}">

        <i class="bi bi-file-earmark-bar-graph-fill"></i>

        <span>Laporan</span>

    </a>

</li>

<li class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">

    <a href="{{ route('admin.settings.index') }}">

        <i class="bi bi-gear-fill"></i>

        <span>Pengaturan</span>

    </a>

</li>
        </ul>

    </div>

    <!-- Footer Sidebar -->
    <div class="sidebar-footer">

        <div class="user-card">

            <img src="https://ui-avatars.com/api/?name=Administrator&background=2563eb&color=ffffff">

            <div>

                <strong>Administrator</strong>

                <small>Online</small>

            </div>

        <form method="POST"
action="{{ route('logout') }}">

@csrf

<button
type="submit"
class="logout-btn">

<i class="bi bi-box-arrow-right"></i>

Logout

</button>

</form>

</aside>