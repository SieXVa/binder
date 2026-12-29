@extends('layouts.V_public')

@section('title', 'Billboard UMKM')

@section('content')
    <div class="mb-4">
        <h1 class="page-title mb-1">Billboard UMKM</h1>
        <p class="page-subtitle mb-0">Temukan bisnis UMKM terbaik dari berbagai kategori</p>
    </div>

    @forelse ($categories as $category)
        @if (isset($profiles[$category]) && $profiles[$category]->isNotEmpty())
            <div class="mb-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                        <i class="bi bi-tag-fill"></i>
                    </span>
                    <h2 class="card-title mb-0">{{ $category }}</h2>
                    <span class="binder-chip">{{ $profiles[$category]->count() }} UMKM</span>
                </div>
                <div class="row g-4">
                    @foreach ($profiles[$category] as $profile)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="card binder-card-flush h-100 mb-0">
                                @if ($profile->image_path)
                                    <img src="{{ asset('storage/' . $profile->image_path) }}" class="umkm-cover" alt="{{ $profile->umkm_name }}">
                                @else
                                    <div class="umkm-cover-placeholder">
                                        <i class="bi bi-storefront fs-1"></i>
                                    </div>
                                @endif
                                <div class="binder-card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                        <h3 class="card-title mb-0">{{ $profile->umkm_name }}</h3>
                                        <span class="binder-chip">{{ $profile->category }}</span>
                                    </div>
                                    <p class="table-pagination-info mb-2">
                                        <i class="bi bi-geo-alt-fill"></i> {{ $profile->location }}
                                    </p>
                                    <p class="text-muted-green small mb-3 flex-grow-1">{{ Str::limit($profile->description, 90) }}</p>
                                    <a href="{{ route('billboard.show', $profile->id) }}" class="btn-custom btn-custom-outline-primary w-100">
                                        Lihat Detail <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @empty
        <div class="card">
            <div class="binder-empty">
                <i class="bi bi-inbox"></i>
                <p class="mb-0">Belum ada UMKM yang terdaftar di billboard.</p>
            </div>
        </div>
    @endforelse

    @if ($categories->isNotEmpty() && collect($profiles)->flatten(1)->isEmpty())
        <div class="card">
            <div class="binder-empty">
                <i class="bi bi-inbox"></i>
                <p class="mb-0">Belum ada UMKM yang terdaftar di billboard.</p>
            </div>
        </div>
    @endif
@endsection
