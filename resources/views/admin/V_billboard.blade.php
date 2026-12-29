@extends('layouts.V_admin')

@section('title', 'Kelola Billboard')
@section('subtitle', 'Daftar billboard UMKM yang tersedia di sistem')

@section('content')
    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari billboard...">
            </div>
            <span class="binder-chip"><i class="bi bi-grid-1x2"></i> {{ $billboards->count() }} Billboard</span>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nama UMKM</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Pemilik</th>
                        <th>Status</th>
                        <th>Ajuan</th>
                        <th class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($billboards as $billboard)
                        @php
                            $billboardStatusMap = [
                                'active' => ['Aktif', 'success'],
                                'pending' => ['Pending', 'pending'],
                                'inactive' => ['Nonaktif', 'failed'],
                                'rejected' => ['Ditolak', 'failed'],
                            ];
                            $billboardStatus = $billboardStatusMap[$billboard->status] ?? [ucfirst($billboard->status), 'failed'];
                        @endphp
                        <tr>
                            <td class="table-product-name">{{ $billboard->umkm_name }}</td>
                            <td><span class="binder-chip">{{ $billboard->category }}</span></td>
                            <td>{{ $billboard->location }}</td>
                            <td>{{ $billboard->owner->name ?? '-' }}</td>
                            <td><span class="badge-table {{ $billboardStatus[1] }}">{{ $billboardStatus[0] }}</span></td>
                            <td>{{ $billboard->interests_count }}</td>
                            <td class="no-print">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('billboard.show', $billboard->id) }}" class="table-btn-action" title="Lihat postingan">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.billboard.delete', $billboard->id) }}" method="POST" class="d-inline" data-confirm="Hapus postingan billboard ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="table-btn-action delete" title="Hapus billboard"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted-green py-4">Belum ada billboard.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
