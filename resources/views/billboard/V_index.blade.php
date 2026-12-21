@extends('layouts.V_app')

@section('title', 'Billboard')

@section('content')
    <section class="hero-gradient text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Billboard UMKM</h2>
            <p class="text-white-50 mb-0">Temukan bisnis UMKM terbaik dari berbagai kategori</p>
        </div>
    </section>

    <section class="py-4 py-md-5">
        <div class="container">
            @forelse ($categories as $category)
                @if (isset($profiles[$category]) && $profiles[$category]->isNotEmpty())
                    <div class="mb-4 mb-md-5">
                        <h4 class="section-title text-primary fw-bold mb-3 mb-md-4">
                            <i class="bi bi-tag-fill me-2"></i>{{ $category }}
                        </h4>
                        <div class="row g-3 g-md-4">
                            @foreach ($profiles[$category] as $profile)
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <div class="card h-100 border-0 shadow-sm umkm-card">
                                        @if ($profile->image_path)
                                            <img src="{{ asset('storage/' . $profile->image_path) }}" class="card-img-top" alt="{{ $profile->umkm_name }}">
                                        @else
                                            <div class="hero-gradient text-white d-flex align-items-center justify-content-center" style="height: 180px;">
                                                <i class="bi bi-storefront" style="font-size: 3.5rem;"></i>
                                            </div>
                                        @endif
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                                <h5 class="card-title fw-bold mb-0">{{ $profile->umkm_name }}</h5>
                                                <span class="badge bg-primary-subtle text-primary">{{ $profile->category }}</span>
                                            </div>
                                            <p class="text-muted small mb-2">
                                                <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $profile->location }}
                                            </p>
                                            <p class="card-text text-muted small mb-3">{{ Str::limit($profile->description, 90) }}</p>
                                            <a href="{{ route('billboard.detail', $profile->id) }}" class="btn btn-outline-primary w-100">
                                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-primary" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3">Belum ada UMKM yang terdaftar di billboard.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
