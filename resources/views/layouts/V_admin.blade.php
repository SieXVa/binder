<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Binder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f8ff; }
        .hero-gradient { background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%); }
        .section-title { border-left: 4px solid #0d6efd; padding-left: .75rem; }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            background: #fff;
            border-right: 1px solid #e3ebf7;
            box-shadow: 2px 0 12px rgba(13, 110, 253, .06);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }
        .admin-sidebar .sidebar-brand {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e9f0fb;
        }
        .admin-sidebar .sidebar-scroll {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: .75rem;
        }
        .admin-sidebar .nav-link {
            color: #334155;
            border-radius: .5rem;
            padding: .6rem .8rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: .55rem;
        }
        .admin-sidebar .nav-link:hover { background: #eef4ff; color: #0d6efd; }
        .admin-sidebar .nav-link.active { background: #0d6efd; color: #fff; }
        .admin-sidebar .nav-link .bi-chevron-down { margin-left: auto; transition: transform .2s ease; font-size: .8rem; }
        .admin-sidebar .nav-link[aria-expanded="true"] .bi-chevron-down { transform: rotate(180deg); }
        .admin-sidebar .sub-menu { padding-left: 1.9rem; }
        .admin-sidebar .sub-menu .nav-link { padding: .45rem .7rem; font-size: .92rem; }
        .admin-sidebar .sub-menu .nav-link.active { background: #e7f0ff; color: #0d6efd; font-weight: 600; }

        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid #e3ebf7;
            padding: .75rem 1.25rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .admin-content { flex: 1 1 auto; padding: 1.5rem; }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .45);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .sidebar-overlay.show { display: block; }
        }

        @media print {
            .admin-sidebar, .admin-topbar, .sidebar-overlay, .no-print { display: none !important; }
            body { background: #fff !important; }
            .admin-main { margin-left: 0 !important; min-height: auto !important; }
            .admin-content { padding: 0 !important; }
            .hero-gradient { background: #fff !important; color: #000 !important; border-bottom: 2px solid #000; }
            .hero-gradient p, .hero-gradient .text-white-50 { color: #333 !important; }
            .card { box-shadow: none !important; border: 1px solid #ccc !important; }
            .table thead th { background: #eee !important; color: #000 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            a { text-decoration: none !important; color: #000 !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="admin-sidebar" id="adminSidebar">
        @include('admin._sidebar')
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm d-lg-none" id="sidebarToggle" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-primary">@yield('title', 'Dashboard Admin')</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small d-none d-sm-inline">
                        <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name ?? 'Admin' }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="no-print">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="container-fluid px-4 pt-3 no-print">
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-0" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container-fluid px-4 pt-3 no-print">
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-0" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        <main class="admin-content">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggle = document.getElementById('sidebarToggle');

            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('open');
                    overlay.classList.toggle('show');
                });
            }
            overlay.addEventListener('click', closeSidebar);
        })();
    </script>
    @stack('scripts')
</body>
</html>
