@extends('layouts.V_app')

@section('title', 'Edit Billboard')
@section('subtitle', 'Perbarui informasi bisnis "' . $profile->umkm_name . '"')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Edit Billboard</h2>
                    <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                        <i class="bi bi-pencil-square"></i>
                    </span>
                </div>

                <form action="{{ route('umkm.update', $profile->id) }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="umkm_name" class="form-label-custom">Nama UMKM</label>
                        <input type="text" class="form-control-custom @error('umkm_name') is-invalid-custom @enderror" id="umkm_name" name="umkm_name" value="{{ old('umkm_name', $profile->umkm_name) }}" required>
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
                                    <option value="{{ $category }}" @selected(old('category', $profile->category) === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="location" class="form-label-custom">Lokasi</label>
                            <input type="text" class="form-control-custom @error('location') is-invalid-custom @enderror" id="location" name="location" value="{{ old('location', $profile->location) }}" required>
                            @error('location')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label-custom">Deskripsi</label>
                        <textarea class="form-control-custom @error('description') is-invalid-custom @enderror" id="description" name="description" rows="5" required>{{ old('description', $profile->description) }}</textarea>
                        @error('description')
                            <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="contact_info" class="form-label-custom">Kontak</label>
                            <input type="text" class="form-control-custom @error('contact_info') is-invalid-custom @enderror" id="contact_info" name="contact_info" value="{{ old('contact_info', $profile->contact_info) }}" required>
                            @error('contact_info')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="image" class="form-label-custom">Foto Banner</label>
                            @if ($profile->image_path)
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <img src="{{ asset('storage/' . $profile->image_path) }}" alt="banner" style="height: 48px; width: 48px; object-fit: cover;" class="rounded-3">
                                    <small class="text-muted-green">Gambar saat ini</small>
                                </div>
                            @endif
                            <input type="file" class="form-control-custom @error('image') is-invalid-custom @enderror" id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="status" class="form-label-custom">Status Billboard</label>
                        <select class="form-select-custom @error('status') is-invalid-custom @enderror" id="status" name="status" required>
                            <option value="active" @selected(old('status', $profile->status === 'active' ? 'active' : 'inactive') === 'active')>Aktif</option>
                            <option value="inactive" @selected(old('status', $profile->status === 'active' ? 'active' : 'inactive') === 'inactive')>Nonaktif</option>
                        </select>
                        <small class="text-muted-green d-block mt-1">Billboard nonaktif tidak akan tampil di halaman publik.</small>
                        @error('status')
                            <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check-lg"></i> Perbarui
                        </button>
                        <a href="{{ route('umkm.dasbor') }}" class="btn-custom btn-custom-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
