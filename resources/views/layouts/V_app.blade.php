<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Binder') - Tindernya UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        html, body { max-width: 100%; overflow-x: hidden; }
        body { background-color: #f4f8ff; }
        img { max-width: 100%; }
        .hero-gradient {
            background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
        }
        .section-title {
            border-start: 4px solid #0d6efd;
            padding-left: .75rem;
        }
        .umkm-card img.card-img-top { height: 180px; object-fit: cover; }
        .umkm-card .card-title { overflow-wrap: anywhere; }
        .brand-badge { font-size: .65rem; letter-spacing: .5px; }
        .landing-icon { font-size: clamp(6rem, 22vw, 12rem); opacity: .9; line-height: 1; }
        @media (max-width: 767.98px) {
            .hero-gradient .display-3 { font-size: 2.5rem; }
            .hero-gradient .fs-3 { font-size: 1.15rem !important; }
            .hero-gradient .lead { font-size: 1rem; }
            .section-title { font-size: 1.2rem; }
        }
        @media (max-width: 400px) {
            .navbar-brand { font-size: .95rem; }
            .brand-badge { font-size: .55rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('landing') }}">
                <i class="bi bi-bookmark-heart-fill me-1"></i>Binder
                <span class="badge bg-primary-subtle text-primary ms-1 brand-badge">TINDERNYA UMKM</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    @auth
                        @if (auth()->user()->role !== 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('billboard.index') }}">Billboard</a></li>
                        @endif
                        @if (auth()->user()->role === 'umkm')
                            <li class="nav-item"><a class="nav-link" href="{{ route('umkm.dashboard') }}">Bisnis Saya</a></li>
                        @endif
                        @if (auth()->user()->role === 'investor')
                            <li class="nav-item"><a class="nav-link" href="{{ route('investor.interests') }}">Ketertarikan Saya</a></li>
                        @endif
                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-light btn-sm text-primary fw-bold ms-lg-2">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item">
                            <a class="btn btn-light btn-sm text-primary fw-bold ms-lg-2" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @if (session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-primary text-white text-center py-3 mt-auto">
        <div class="container">
            <span class="fw-bold">Binder</span> &mdash; Tindernya UMKM &copy; {{ date('Y') }}
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
