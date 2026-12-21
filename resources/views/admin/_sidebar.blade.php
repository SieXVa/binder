@php
    $userOpen = request()->routeIs('admin.users.*') || request()->routeIs('admin.reports.*');
    $laporanOpen = request()->routeIs('admin.reports.*');
    $billboardOpen = request()->routeIs('admin.billboards') || request()->routeIs('admin.categories*');
@endphp

<div class="sidebar-brand">
    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
        <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3" style="width: 38px; height: 38px;">
            <i class="bi bi-bookmark-heart-fill"></i>
        </span>
        <span>
            <span class="fw-bold text-primary d-block lh-1">Binder</span>
            <small class="text-muted" style="font-size: .68rem; letter-spacing: .5px;">PANEL ADMIN</small>
        </span>
    </a>
</div>

<div class="sidebar-scroll">
    <ul class="nav flex-column gap-1">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="#userMenu" data-bs-toggle="collapse" role="button"
               aria-expanded="{{ $userOpen ? 'true' : 'false' }}" aria-controls="userMenu"
               class="nav-link {{ $userOpen ? 'text-primary fw-semibold' : '' }}">
                <i class="bi bi-people-fill"></i>User
                <i class="bi bi-chevron-down"></i>
            </a>
            <div class="collapse {{ $userOpen ? 'show' : '' }}" id="userMenu">
                <ul class="nav flex-column sub-menu gap-1 mt-1">
                    <li>
                        <a href="{{ route('admin.users.investor') }}" class="nav-link {{ request()->routeIs('admin.users.investor') ? 'active' : '' }}">
                            <i class="bi bi-cash-coin"></i>Data Investor
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.umkm') }}" class="nav-link {{ request()->routeIs('admin.users.umkm') ? 'active' : '' }}">
                            <i class="bi bi-shop"></i>Data UMKM
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a href="#laporanMenu" data-bs-toggle="collapse" role="button"
               aria-expanded="{{ $laporanOpen ? 'true' : 'false' }}" aria-controls="laporanMenu"
               class="nav-link {{ $laporanOpen ? 'text-primary fw-semibold' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>Laporan
                <i class="bi bi-chevron-down"></i>
            </a>
            <div class="collapse {{ $laporanOpen ? 'show' : '' }}" id="laporanMenu">
                <ul class="nav flex-column sub-menu gap-1 mt-1">
                    <li>
                        <a href="{{ route('admin.reports.investor') }}" class="nav-link {{ request()->routeIs('admin.reports.investor') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>Laporan Investor
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.umkm') }}" class="nav-link {{ request()->routeIs('admin.reports.umkm') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>Laporan UMKM
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a href="#billboardMenu" data-bs-toggle="collapse" role="button"
               aria-expanded="{{ $billboardOpen ? 'true' : 'false' }}" aria-controls="billboardMenu"
               class="nav-link {{ $billboardOpen ? 'text-primary fw-semibold' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>Billboard
                <i class="bi bi-chevron-down"></i>
            </a>
            <div class="collapse {{ $billboardOpen ? 'show' : '' }}" id="billboardMenu">
                <ul class="nav flex-column sub-menu gap-1 mt-1">
                    <li>
                        <a href="{{ route('admin.billboards') }}" class="nav-link {{ request()->routeIs('admin.billboards') ? 'active' : '' }}">
                            <i class="bi bi-grid-1x2-fill"></i>Data Billboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories') }}" class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                            <i class="bi bi-tags-fill"></i>Kategori Billboard
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.cooperations') }}" class="nav-link {{ request()->routeIs('admin.cooperations') ? 'active' : '' }}">
                <i class="bi bi-handshake-fill"></i>Kerja Sama
            </a>
        </li>
    </ul>
</div>

<div class="p-3 border-top small text-muted">
    <i class="bi bi-shield-lock me-1"></i>Admin Binder
</div>
