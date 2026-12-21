@extends('layouts.V_app')

@section('title', 'Selamat Datang')

@section('content')
    <section class="hero-gradient text-white py-4 py-md-5">
        <div class="container py-3 py-md-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7 text-center text-lg-start">
                    <h1 class="display-3 fw-bold mb-3">Binder</h1>
                    <p class="fs-3 text-white-50 fw-semibold mb-2">Tindernya UMKM</p>
                    <p class="lead mb-4">
                        Platform billboard &amp; matchmaking untuk UMKM Indonesia. Pamerkan bisnis Anda,
                        temukan UMKM menarik, dan jalin kerja sama antara pelaku usaha dengan investor
                        &mdash; semudah "swipe kanan".
                    </p>
                    <div class="d-flex gap-2 flex-wrap justify-content-center justify-content-lg-start">
                        @auth
                            <a href="{{ route('billboard.index') }}" class="btn btn-light text-primary fw-bold btn-lg px-4">
                                <i class="bi bi-grid-1x2-fill me-1"></i>Lihat Billboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light text-primary fw-bold btn-lg px-4">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light fw-bold btn-lg px-4">Register</a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <i class="bi bi-people-fill text-white landing-icon"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 py-md-5">
        <div class="container">
            <div class="row g-3 g-md-4">
                <div class="col-12 col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-shop fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-primary">Billboard Digital</h5>
                            <p class="text-muted mb-0">Tampilkan bisnis UMKM Anda di etalase digital yang terbagi per kategori: Makanan, Jasa, Fashion, Teknologi, dan lainnya.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-handshake fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-primary">Matchmaking Investor</h5>
                            <p class="text-muted mb-0">Investor dapat menemukan UMKM potensial dan langsung mengajukan kerja sama melalui tombol "Ajukan Kerja Sama".</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-shield-check fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-primary">Termoderasi Admin</h5>
                            <p class="text-muted mb-0">Seluruh konten dan pengguna dikelola oleh admin agar billboard tetap aman dan berkualitas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
