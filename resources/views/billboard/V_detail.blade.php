@extends('layouts.V_app')

@section('title', $profile->umkm_name)

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        @if ($profile->image_path)
                            <img src="{{ asset('storage/' . $profile->image_path) }}" class="card-img-top" alt="{{ $profile->umkm_name }}" style="height: 280px; object-fit: cover;">
                        @else
                            <div class="hero-gradient text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                                <i class="bi bi-storefront" style="font-size: 4rem;"></i>
                            </div>
                        @endif
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                                <div>
                                    <h2 class="fw-bold text-primary mb-2">{{ $profile->umkm_name }}</h2>
                                    <span class="badge bg-primary-subtle text-primary mb-2">{{ $profile->category }}</span>
                                </div>
                                <span class="badge {{ $profile->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($profile->status) }}
                                </span>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="bg-primary-subtle rounded-3 p-3 h-100">
                                        <small class="text-primary fw-bold d-block mb-1"><i class="bi bi-geo-alt-fill me-1"></i>LOKASI</small>
                                        <span class="fw-semibold">{{ $profile->location }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-primary-subtle rounded-3 p-3 h-100">
                                        <small class="text-primary fw-bold d-block mb-1"><i class="bi bi-person-fill me-1"></i>PEMILIK</small>
                                        <span class="fw-semibold">{{ $profile->owner->name ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            <h5 class="fw-bold text-primary section-title mb-3">Deskripsi</h5>
                            <p class="text-muted" style="white-space: pre-line;">{{ $profile->description }}</p>

                            @if (auth()->check() && auth()->user()->role === 'investor')
                                <hr class="my-4">
                                <h5 class="fw-bold text-primary">Ajukan Kerja Sama</h5>
                                <p class="text-muted small">Kirim ketertarikan Anda dan dapatkan kontak UMKM.</p>
                                <form action="{{ route('investor.connect', $profile->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <textarea class="form-control" name="message" rows="3" placeholder="Tulis pesan untuk pemilik UMKM (opsional)..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary fw-bold px-4">
                                        <i class="bi bi-handshake-fill me-1"></i>Ajukan Kerja Sama / Hubungi
                                    </button>
                                </form>
                            @elseif (!auth()->check())
                                <hr class="my-4">
                                <div class="alert alert-primary d-flex flex-wrap justify-content-between align-items-center mb-0">
                                    <span><i class="bi bi-info-circle-fill me-1"></i>Ingin mengajukan kerja sama dengan UMKM ini?</span>
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm fw-bold mt-2 mt-sm-0">Login sebagai Investor</a>
                                </div>
                            @endif

                            <a href="{{ route('billboard.index') }}" class="btn btn-outline-primary mt-4">
                                <i class="bi bi-arrow-left me-1"></i>Kembali ke Billboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
