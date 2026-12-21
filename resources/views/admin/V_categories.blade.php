@extends('layouts.V_admin')

@section('title', 'Kategori Billboard')

@section('content')
    <section class="hero-gradient text-white rounded-4 p-4 mb-4">
        <h4 class="fw-bold mb-1">Kategori Billboard</h4>
        <p class="text-white-50 mb-0">Tambah dan hapus kategori yang digunakan pada billboard UMKM</p>
    </section>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data Anda:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Tambah Kategori</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Kategori</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Contoh: Kuliner" maxlength="100" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold w-100">
                            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="bi bi-tags-fill text-primary me-2"></i>Daftar Kategori</h5>
                    <span class="badge bg-primary">{{ $categories->count() }} Kategori</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Kategori</th>
                                <th class="text-center">Digunakan Billboard</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $category->name }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $category->usage_count > 0 ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $category->usage_count }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        @if ($category->usage_count > 0)
                                            <button type="button" class="btn btn-outline-danger btn-sm" disabled
                                                    title="Kategori masih digunakan oleh billboard">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        @else
                                            <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus kategori">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada kategori billboard.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
