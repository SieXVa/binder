<!DOCTYPE html>
<html lang="id">

<head>
    @include('layouts._head')
</head>

<body>

    <div class="sidebar-wrapper" id="sidebar">
        @include('layouts._sidebar_app')
    </div>

    <div class="main-wrapper">
        <header class="navbar-custom">
            @include('layouts._navbar')
        </header>

        <div class="page-header">
            <div>
                <h1 class="page-title">@yield('title', 'Binder')</h1>
                <p class="page-subtitle">@yield('subtitle', 'Tindernya UMKM')</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap no-print">
                @yield('header_action')
            </div>
        </div>

        @include('layouts._alerts')

        <main class="main-content-area">
            @yield('content')
        </main>

        @include('layouts._footer')
    </div>

    @include('layouts._scripts')
</body>

</html>
