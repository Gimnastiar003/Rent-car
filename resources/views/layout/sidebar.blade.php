<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <a href="{{ route('home') }}" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary fw-bold">RENT CAR</h3>
        </a>

        <!-- USER INFO -->
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle" src="{{ asset('assets/img/user.jpg') }}" style="width: 40px; height: 40px;">
                <span class="bg-success position-absolute bottom-0 end-0 rounded-circle p-1"></span>
            </div>
            <div class="ms-3">
                <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                <small class="text-muted">{{ auth()->user()->role }}</small>
            </div>
        </div>

        <!-- MENU -->
        <div class="navbar-nav w-100">
            <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i>Dashboard
            </a>
            <a href="{{ route('users') }}" class="nav-item nav-link {{ request()->routeIs('users') ? 'active' : '' }}">
                <i class="fa fa-users me-2"></i>Users
            </a>
            <a href="{{ route('mobil') }}" class="nav-item nav-link {{ request()->routeIs('mobil') ? 'active' : '' }}">
                <i class="fa fa-car me-2"></i>Mobil
            </a>
            <a href="{{ route('transaksi') }}"
                class="nav-item nav-link {{ request()->routeIs('transaksi') ? 'active' : '' }}">
                <i class="fa fa-shopping-cart me-2"></i>Transaksi
            </a>

            <a href="{{ route('laporan') }}"
                class="nav-item nav-link {{ request()->routeIs('laporan') ? 'active' : '' }}">
                <i class="fa fa-file-alt me-2"></i>Laporan Transaksi
            </a>



        </div>
    </nav>
</div>
