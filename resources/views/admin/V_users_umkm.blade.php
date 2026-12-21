@extends('layouts.V_admin')

@section('title', 'Pengguna UMKM')

@section('content')
    <section class="hero-gradient text-white rounded-4 p-4 mb-4">
        <h4 class="fw-bold mb-1">Pengguna UMKM</h4>
        <p class="text-white-50 mb-0">Daftar pengguna yang terdaftar sebagai pemilik atau pengelola UMKM</p>
    </section>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-shop text-primary me-2"></i>Data UMKM</h5>
            <span class="badge bg-primary">{{ $users->count() }} UMKM</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jumlah Billboard</th>
                        <th>Terdaftar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge bg-info-subtle text-info">{{ $user->umkm_profiles_count }}</span></td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengguna UMKM.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
