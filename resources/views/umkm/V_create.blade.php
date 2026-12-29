@extends('layouts.V_app')

@section('title', 'Buat Billboard')
@section('subtitle', 'Perkenalkan bisnis Anda kepada investor dan pelaku usaha lain')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Buat Billboard Baru</h2>
                    <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                        <i class="bi bi-shop"></i>
                    </span>
                </div>

                <form action="{{ route('umkm.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="umkm_name" class="form-label-custom">Nama UMKM</label>
                        <input type="text" class="form-control-custom @error('umkm_name') is-invalid-custom @enderror" id="umkm_name" name="umkm_name" value="{{ old('umkm_name') }}" required>
                        @error('umkm_name')
                            <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label-custom">Kategori</label>
                            <select class="form-select-custom @error('category') is-invalid-custom @enderror" id="category" name="category" required>
                                <option value="" disabled @selected(old('category') === '')>-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="location" class="form-label-custom">Lokasi</label>
                            <input type="text" class="form-control-custom @error('location') is-invalid-custom @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Jakarta Selatan" required>
                            @error('location')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label-custom">Deskripsi</label>
                        <textarea class="form-control-custom @error('description') is-invalid-custom @enderror" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="contact_info" class="form-label-custom">Kontak</label>
                            <input type="text" class="form-control-custom @error('contact_info') is-invalid-custom @enderror" id="contact_info" name="contact_info" value="{{ old('contact_info') }}" placeholder="Contoh: 0812xxxxxxx / email@bisnis.com" required>
                            @error('contact_info')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="image" class="form-label-custom">Foto Banner (opsional)</label>
                            <input type="file" class="form-control-custom @error('image') is-invalid-custom @enderror" id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                        <a href="{{ route('umkm.dasbor') }}" class="btn-custom btn-custom-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
