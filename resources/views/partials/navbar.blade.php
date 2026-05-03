<style>
    .navbar .nav-link {
        color: #b85b7c;
        font-weight: 500;
    }

    .navbar .nav-link:hover {
        color: #d26a98;
    }

    .navbar .nav-link.active {
        color: #d26a98;
        font-weight: 600;
    }
</style>

<nav class="navbar navbar-expand-lg shadow-sm"
    style="background:#fff7fb; border-bottom:2px solid #f5c6d9;">
    <div class="container">

        <a class="navbar-brand fw-bold"
            href="{{ url('/') }}"
            style="color:#d26a98; font-size:1.5rem;">
            CHAA WEDDING ORGANIZER
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kliens.*') ? 'active' : '' }}"
                        href="{{ route('kliens.index') }}">
                        Klien
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('paketwos.*') ? 'active' : '' }}"
                        href="{{ route('paketwos.index') }}">
                        Paket WO
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('vendors.*') ? 'active' : '' }}"
                        href="{{ route('vendors.index') }}">
                        Vendor
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pemesanans.*') ? 'active' : '' }}"
                        href="{{ route('pemesanans.index') }}">
                        Pemesanan Paket
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pemesananVendors.*') ? 'active' : '' }}"
                        href="{{ route('pemesananVendors.index') }}">
                        Pemesanan Vendor
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>