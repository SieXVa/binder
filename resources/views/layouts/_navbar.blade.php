@php
    $user = auth()->user();
    $role = $user->role ?? null;
@endphp

<div class="navbar-left">
    <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
        id="desktop-sidebar-toggle" type="button" aria-label="Minimize Sidebar">
        <i class="bi bi-chevron-bar-left"></i>
    </button>
    <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" type="button" aria-label="Toggle Navigation">
        <i class="bi bi-list"></i>
    </button>
</div>

<div class="navbar-actions">
    <div class="dropdown ms-2">
        <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" id="profile-dropdown">
            <span class="navbar-profile-img navbar-profile-initial">{{ strtoupper(substr($user->name ?? 'Tamu', 0, 1)) }}</span>
            <span class="navbar-profile-name d-none d-md-inline">{{ $user->name ?? 'Tamu' }}</span>
            <i class="bi bi-chevron-down navbar-profile-caret"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
            @auth
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                    </form>
                </li>
            @else
                <li><a class="dropdown-item" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                <li><a class="dropdown-item" href="{{ route('register') }}"><i class="bi bi-person-plus"></i> Register</a></li>
            @endauth
        </ul>
    </div>
</div>
