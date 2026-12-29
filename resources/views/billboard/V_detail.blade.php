@extends(auth()->check() ? 'layouts.V_app' : 'layouts.V_public')

@section('title', $profile->umkm_name)
@section('subtitle', $profile->category . ' • ' . $profile->location)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card binder-card-flush">
                @if ($profile->image_path)
                    <img src="{{ asset('storage/' . $profile->image_path) }}" class="umkm-cover" alt="{{ $profile->umkm_name }}" style="height: 280px;">
                @else
                    <div class="umkm-cover-placeholder" style="height: 220px;">
                        <i class="bi bi-storefront" style="font-size: 4rem;"></i>
                    </div>
                @endif
                <div class="binder-card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <h2 class="card-title mb-2" style="font-size: 1.5rem;">{{ $profile->umkm_name }}</h2>
                            <span class="binder-chip">{{ $profile->category }}</span>
                        </div>
                        <span class="badge-table {{ $profile->status === 'active' ? 'success' : ($profile->status === 'pending' ? 'pending' : 'failed') }}">
                            {{ ucfirst($profile->status) }}
                        </span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="binder-info-box">
                                <span class="stat-label d-block mb-1"><i class="bi bi-geo-alt-fill"></i> LOKASI</span>
                                <span class="table-product-name">{{ $profile->location }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="binder-info-box">
                                <span class="stat-label d-block mb-1"><i class="bi bi-person-fill"></i> PEMILIK</span>
                                <span class="table-product-name">{{ $profile->owner->name ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <h3 class="card-title mb-2">Deskripsi</h3>
                    <p class="text-muted-green" style="white-space: pre-line;">{{ $profile->description }}</p>

                    @if (auth()->check() && auth()->user()->role === 'investor')
                        <hr class="my-4">
                        <h3 class="card-title mb-1">Ajukan Kerja Sama</h3>
                        <p class="text-muted-green small mb-3">Kirim ketertarikan Anda dan dapatkan kontak UMKM.</p>
                        <form action="{{ route('investor.ajukan', $profile->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="message" class="form-label-custom">Pesan (opsional)</label>
                                <textarea class="form-control-custom" id="message" name="message" rows="3" placeholder="Tulis pesan untuk pemilik UMKM (opsional)..."></textarea>
                            </div>
                            <button type="submit" class="btn-custom btn-custom-primary">
                                <i class="bi bi-handshake-fill"></i> Ajukan Kerja Sama / Hubungi
                            </button>
                        </form>
                    @elseif (!auth()->check())
                        <hr class="my-4">
                        <div class="alert-custom alert-custom-primary">
                            <i class="bi bi-info-circle-fill alert-custom-icon"></i>
                            <div class="alert-custom-content">
                                Ingin mengajukan kerja sama dengan UMKM ini?
                                <a href="{{ route('login') }}" class="fw-bold text-decoration-underline ms-1">Login sebagai Investor</a>
                            </div>
                        </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('billboard.index') }}" class="btn-custom btn-custom-light">
                            <i class="bi bi-arrow-left"></i> Kembali ke Billboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
