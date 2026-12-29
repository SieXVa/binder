<!DOCTYPE html>
<html lang="id">

<head>
    @include('layouts._head')
</head>

<body>

    <div class="login-wrapper">
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>

        <div class="login-card">
            <a href="{{ route('landing') }}" class="login-brand text-decoration-none">
                <i class="bi bi-asterisk"></i>
                <span>Binder</span>
            </a>

            @yield('content')
        </div>
    </div>

    <script src="{{ asset('spark-admin-v1.0.0/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('spark-admin-v1.0.0/assets/js/auth.js') }}"></script>
    @stack('scripts')
</body>

</html>
