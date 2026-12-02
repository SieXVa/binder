@extends('layouts.V_app')

@section('title', 'Ketertarikan Saya')

@section('content')
    <section class="hero-gradient text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Ketertarikan Saya</h2>
            <p class="text-white-50 mb-0">Daftar UMKM yang Anda ajukan kerja sama</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>Nama UMKM</th>
                                <th>Kategori</th>
                                <th>Kontak</th>
                                <th>Pesan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($interests as $interest)
                                <tr>
                                    <td class="fw-semibold">
                                        <a href="{{ route('billboard.detail', $interest->umkm_id) }}" class="text-decoration-none">
                                            {{ $interest->umkm->umkm_name ?? '-' }}
                                        </a>
                                    </td>
                                    <td><span class="badge bg-primary-subtle text-primary">{{ $interest->umkm->category ?? '-' }}</span></td>
                                    <td>{{ $interest->umkm->contact_info ?? '-' }}</td>
                                    <td>{{ $interest->message ?? '-' }}</td>
                                    <td>
                                        @php
                                            $statusMap = [
                                                'interested' => ['Menunggu', 'bg-warning text-dark'],
                                                'connected' => ['Diterima', 'bg-success'],
                                                'rejected' => ['Ditolak', 'bg-danger'],
                                            ];
                                            $status = $statusMap[$interest->status] ?? [ucfirst($interest->status), 'bg-secondary'];
                                        @endphp
                                        <span class="badge {{ $status[1] }}">{{ $status[0] }}</span>
                                    </td>
                                    <td>{{ $interest->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox" style="font-size: 2.5rem;"></i>
                                        <p class="mt-2 mb-0">Belum ada ketertarikan. Telusuri <a href="{{ route('billboard.index') }}">Billboard</a> untuk memulai.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
