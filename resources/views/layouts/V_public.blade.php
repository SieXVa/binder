@php
    $user = auth()->user();
    $role = $user->role ?? null;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    @include('layouts._head')
</head>

<body class="public-body">

    <header class="public-navbar">
        <div class="container d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <a href="{{ route('landing') }}" class="public-brand">
                <i class="bi bi-asterisk"></i>
                <span>Binder</span>
            </a>
            <nav class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('billboard.index') }}" class="public-nav-link">Billboard</a>
                @auth
                    @if ($role === 'admin')
                        <a href="{{ route('admin.dasbor') }}" class="public-nav-link">Dashboard Admin</a>
                    @elseif ($role === 'umkm')
                        <a href="{{ route('umkm.dasbor') }}" class="public-nav-link">Bisnis Saya</a>
                    @elseif ($role === 'investor')
                        <a href="{{ route('investor.ketertarikan') }}" class="public-nav-link">Ketertarikan Saya</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-custom btn-custom-secondary">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="public-nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-custom btn-custom-secondary">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="public-main">
        <div class="container">
            @include('layouts._alerts')
            @yield('content')
        </div>
    </main>

    <div class="container public-footer">
        @include('layouts._footer')
    </div>

    @include('layouts._scripts')
</body>

</html>
