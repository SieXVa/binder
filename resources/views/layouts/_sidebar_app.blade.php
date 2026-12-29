@php
    $user = auth()->user();
    $role = $user->role ?? null;
@endphp

<a href="{{ route('landing') }}" class="sidebar-brand">
    <i class="bi bi-asterisk"></i>
    <span>Binder</span>
</a>

<div class="flex-grow-1 overflow-y-auto">
    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>
        <ul class="sidebar-menu-list">
            @if ($role !== 'admin')
                <li class="sidebar-menu-item">
                    <a href="{{ route('billboard.index') }}" class="sidebar-menu-link {{ request()->routeIs('billboard.index') ? 'active' : '' }}" title="Billboard">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Billboard</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>

    @if ($role === 'umkm')
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Bisnis Saya</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('umkm.dasbor') }}" class="sidebar-menu-link {{ request()->routeIs('umkm.dasbor') ? 'active' : '' }}" title="Dashboard UMKM">
                        <i class="bi bi-shop"></i>
                        <span>Dashboard UMKM</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('umkm.create') }}" class="sidebar-menu-link {{ request()->routeIs('umkm.create') ? 'active' : '' }}" title="Buat Billboard">
                        <i class="bi bi-plus-square"></i>
                        <span>Buat Billboard</span>
                    </a>
                </li>
            </ul>
        </div>
    @elseif ($role === 'investor')
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Investor</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('investor.ketertarikan') }}" class="sidebar-menu-link {{ request()->routeIs('investor.*') ? 'active' : '' }}" title="Ketertarikan Saya">
                        <i class="bi bi-bookmark-heart-fill"></i>
                        <span>Ketertarikan Saya</span>
                    </a>
                </li>
            </ul>
        </div>
    @elseif ($role === 'admin')
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Admin</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dasbor') }}" class="sidebar-menu-link" title="Panel Admin">
                        <i class="bi bi-speedometer2"></i>
                        <span>Panel Admin</span>
                    </a>
                </li>
            </ul>
        </div>
    @endif

    @guest
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Akun</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('login') }}" class="sidebar-menu-link {{ request()->routeIs('login') ? 'active' : '' }}" title="Login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Login</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('register') }}" class="sidebar-menu-link {{ request()->routeIs('register') ? 'active' : '' }}" title="Register">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>Register</span>
                    </a>
                </li>
            </ul>
        </div>
    @endguest
</div>

<div class="sidebar-profile">
    <span class="sidebar-profile-img sidebar-profile-initial">{{ strtoupper(substr($user->name ?? 'Tamu', 0, 1)) }}</span>
    <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">{{ $user->name ?? 'Tamu' }}</div>
        <div class="sidebar-profile-email">{{ $user->email ?? 'Silakan login' }}</div>
    </div>
</div>
