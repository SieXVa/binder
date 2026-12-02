@extends('layouts.V_app')

@section('title', 'Buat Billboard')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="fw-bold text-primary mb-1">Buat Billboard Baru</h3>
                            <p class="text-muted mb-4">Perkenalkan bisnis Anda kepada investor dan pelaku usaha lain.</p>

                            <form action="{{ route('umkm.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                                @csrf
                                <div class="mb-3">
                                    <label for="umkm_name" class="form-label fw-semibold text-primary">Nama UMKM</label>
                                    <input type="text" class="form-control @error('umkm_name') is-invalid @enderror" id="umkm_name" name="umkm_name" value="{{ old('umkm_name') }}" required>
                                    @error('umkm_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="category" class="form-label fw-semibold text-primary">Kategori</label>
                                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                            <option value="" disabled @selected(old('category') === '')>-- Pilih Kategori --</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                                            @endforeach
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="location" class="form-label fw-semibold text-primary">Lokasi</label>
                                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Jakarta Selatan" required>
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label fw-semibold text-primary">Deskripsi</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="contact_info" class="form-label fw-semibold text-primary">Kontak</label>
                                        <input type="text" class="form-control @error('contact_info') is-invalid @enderror" id="contact_info" name="contact_info" value="{{ old('contact_info') }}" placeholder="Contoh: 0812xxxxxxx / email@bisnis.com" required>
                                        @error('contact_info')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="image" class="form-label fw-semibold text-primary">Foto Banner (opsional)</label>
                                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary fw-bold px-4">
                                        <i class="bi bi-check-lg me-1"></i>Simpan
                                    </button>
                                    <a href="{{ route('umkm.dashboard') }}" class="btn btn-outline-primary">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
