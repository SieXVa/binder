@php
    $userOpen = request()->routeIs('admin.pengguna.*');
    $laporanOpen = request()->routeIs('admin.laporan.*');
    $billboardOpen = request()->routeIs('admin.billboard') || request()->routeIs('admin.kategori*');
    $admin = auth()->user();
@endphp

<a href="{{ route('admin.dasbor') }}" class="sidebar-brand">
    <i class="bi bi-asterisk"></i>
    <span>Binder Admin</span>
</a>

<div class="flex-grow-1 overflow-y-auto">
    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="{{ route('admin.dasbor') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dasbor') ? 'active' : '' }}" title="Dashboard">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('admin.kerja-sama') }}" class="sidebar-menu-link {{ request()->routeIs('admin.kerja-sama') ? 'active' : '' }}" title="Kerja Sama">
                    <i class="bi bi-handshake-fill"></i>
                    <span>Kerja Sama</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Laporan</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="#laporanMenu" data-bs-toggle="collapse" role="button"
                    aria-expanded="{{ $laporanOpen ? 'true' : 'false' }}" aria-controls="laporanMenu"
                    class="sidebar-menu-link {{ $laporanOpen ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Laporan</span>
                    <i class="bi bi-chevron-down dropdown-caret"></i>
                </a>
                <div class="collapse {{ $laporanOpen ? 'show' : '' }}" id="laporanMenu">
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{ route('admin.laporan.investor') }}" class="sidebar-submenu-link {{ request()->routeIs('admin.laporan.investor') ? 'active' : '' }}">
                                Laporan Investor
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.laporan.umkm') }}" class="sidebar-submenu-link {{ request()->routeIs('admin.laporan.umkm') ? 'active' : '' }}">
                                Laporan UMKM
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>

    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Pengguna</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="#userMenu" data-bs-toggle="collapse" role="button"
                    aria-expanded="{{ $userOpen ? 'true' : 'false' }}" aria-controls="userMenu"
                    class="sidebar-menu-link {{ $userOpen ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>User</span>
                    <i class="bi bi-chevron-down dropdown-caret"></i>
                </a>
                <div class="collapse {{ $userOpen ? 'show' : '' }}" id="userMenu">
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{ route('admin.pengguna.investor') }}" class="sidebar-submenu-link {{ request()->routeIs('admin.pengguna.investor') ? 'active' : '' }}">
                                Data Investor
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.pengguna.umkm') }}" class="sidebar-submenu-link {{ request()->routeIs('admin.pengguna.umkm') ? 'active' : '' }}">
                                Data UMKM
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>

    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Billboard</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="#billboardMenu" data-bs-toggle="collapse" role="button"
                    aria-expanded="{{ $billboardOpen ? 'true' : 'false' }}" aria-controls="billboardMenu"
                    class="sidebar-menu-link {{ $billboardOpen ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Billboard</span>
                    <i class="bi bi-chevron-down dropdown-caret"></i>
                </a>
                <div class="collapse {{ $billboardOpen ? 'show' : '' }}" id="billboardMenu">
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{ route('admin.billboard') }}" class="sidebar-submenu-link {{ request()->routeIs('admin.billboard') ? 'active' : '' }}">
                                Data Billboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.kategori') }}" class="sidebar-submenu-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">
                                Kategori Billboard
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</div>

<div class="sidebar-profile">
    <span class="sidebar-profile-img sidebar-profile-initial">{{ strtoupper(substr($admin->name ?? 'Administrator', 0, 1)) }}</span>
    <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">{{ $admin->name ?? 'Administrator' }}</div>
        <div class="sidebar-profile-email">{{ $admin->email ?? 'admin@email.com' }}</div>
    </div>
</div>
