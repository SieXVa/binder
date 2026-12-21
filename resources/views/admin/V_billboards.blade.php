@extends('layouts.V_admin')

@section('title', 'Kelola Billboard')

@section('content')
    <section class="hero-gradient text-white rounded-4 p-4 mb-4">
        <h4 class="fw-bold mb-1">Kelola Billboard</h4>
        <p class="text-white-50 mb-0">Daftar billboard UMKM yang tersedia di sistem</p>
    </section>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-grid-1x2-fill text-primary me-2"></i>Data Billboard</h5>
            <span class="badge bg-primary">{{ $billboards->count() }} Billboard</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Nama UMKM</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Pemilik</th>
                        <th>Status</th>
                        <th>Ajuan</th>
                        <th class="text-end no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($billboards as $billboard)
                        <tr>
                            <td class="fw-semibold">{{ $billboard->umkm_name }}</td>
                            <td><span class="badge bg-primary-subtle text-primary">{{ $billboard->category }}</span></td>
                            <td>{{ $billboard->location }}</td>
                            <td>{{ $billboard->owner->name ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $billboard->status === 'active' ? 'bg-success' : ($billboard->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ ucfirst($billboard->status) }}
                                </span>
                            </td>
                            <td>{{ $billboard->interests_count }}</td>
                            <td class="text-end no-print">
                                <a href="{{ route('billboard.detail', $billboard->id) }}" class="btn btn-outline-primary btn-sm me-1" title="Lihat postingan">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <form action="{{ route('admin.umkm.delete', $billboard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus postingan billboard ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada billboard.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
