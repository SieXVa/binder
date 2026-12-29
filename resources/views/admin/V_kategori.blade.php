@extends('layouts.V_admin')

@section('title', 'Kategori Billboard')
@section('subtitle', 'Tambah dan hapus kategori yang digunakan pada billboard UMKM')

@section('content')
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const errors = @json($errors->all());
                Swal.fire({
                    icon: 'error',
                    title: 'Periksa kembali data Anda',
                    html: '<ul class="mb-0 text-start ps-3"></ul>',
                    didOpen: function () {
                        const list = document.querySelector('.swal2-html-container ul');
                        if (!list) {
                            return;
                        }
                        errors.forEach(function (message) {
                            const item = document.createElement('li');
                            item.textContent = message;
                            list.appendChild(item);
                        });
                    },
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#072F1F'
                });
            });
        </script>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-header">
                    <h2 class="card-title">Tambah Kategori</h2>
                    <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                        <i class="bi bi-plus-lg"></i>
                    </span>
                </div>
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label-custom">Nama Kategori</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="form-control-custom @error('name') is-invalid-custom @enderror"
                            placeholder="Contoh: Kuliner" maxlength="100" required>
                        @error('name')
                            <div class="form-feedback-custom invalid-custom">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="btn-custom btn-custom-primary w-100">
                        <i class="bi bi-plus-lg"></i> Tambah Kategori
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="table-card-custom">
                <div class="table-header-control">
                    <div class="table-search-box">
                        <i class="bi bi-search table-search-icon"></i>
                        <input type="text" class="table-search-input" placeholder="Cari kategori...">
                    </div>
                    <span class="binder-chip"><i class="bi bi-tags"></i> {{ $categories->count() }} Kategori</span>
                </div>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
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
                                    <td class="table-order-id">{{ $loop->iteration }}</td>
                                    <td class="table-product-name">{{ $category->name }}</td>
                                    <td class="text-center">
                                        <span class="badge-table {{ $category->usage_count > 0 ? 'pending' : 'success' }}">
                                            {{ $category->usage_count }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        @if ($category->usage_count > 0)
                                            <button type="button" class="table-btn-action delete" disabled
                                                title="Kategori masih digunakan oleh billboard" style="opacity:.4; cursor:not-allowed;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @else
                                            <form action="{{ route('admin.kategori.delete', $category->id) }}" method="POST" class="d-inline"
                                                data-confirm="Hapus kategori {{ $category->name }}?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="table-btn-action delete" title="Hapus kategori">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted-green py-4">Belum ada kategori billboard.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
