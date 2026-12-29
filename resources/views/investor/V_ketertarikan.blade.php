@extends('layouts.V_app')

@section('title', 'Ketertarikan Saya')
@section('subtitle', 'Daftar UMKM yang Anda ajukan kerja sama')

@section('header_action')
    <a href="{{ route('billboard.index') }}" class="btn-custom btn-custom-light">
        <i class="bi bi-grid-1x2"></i> Telusuri Billboard
    </a>
@endsection

@section('content')
    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari UMKM...">
            </div>
            <span class="binder-chip"><i class="bi bi-bookmark-heart"></i> {{ $interests->count() }} Ketertarikan</span>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nama UMKM</th>
                        <th>Kategori</th>
                        <th>Kontak</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($interests as $interest)
                        @php
                            $badgeClass = match ($interest->status) {
                                'completed' => 'success',
                                'rejected' => 'failed',
                                default => 'pending',
                            };
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('billboard.show', $interest->umkm_id) }}" class="table-product-name text-decoration-none">
                                    {{ $interest->umkm->umkm_name ?? '-' }}
                                </a>
                            </td>
                            <td><span class="binder-chip">{{ $interest->umkm->category ?? '-' }}</span></td>
                            <td>{{ $interest->umkm->contact_info ?? '-' }}</td>
                            <td style="white-space: normal; min-width: 160px;">{{ $interest->message ?? '-' }}</td>
                            <td><span class="badge-table {{ $badgeClass }}">{{ $interest->status_label }}</span></td>
                            <td>{{ $interest->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    @if ($interest->status === 'on_progress')
                                        <a href="{{ route('investor.kerja-sama.formulir', $interest->id) }}" class="btn-custom btn-custom-primary btn-custom-sm">
                                            <i class="bi bi-pencil-square"></i> Isi Formulir
                                        </a>
                                    @elseif ($interest->status === 'completed')
                                        <a href="{{ route('investor.kerja-sama.dokumen', $interest->id) }}" class="btn-custom btn-custom-secondary btn-custom-sm">
                                            <i class="bi bi-file-earmark-text"></i> Lihat Dokumen
                                        </a>
                                    @else
                                        <span class="text-muted-green">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="binder-empty">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mb-0">Belum ada ketertarikan. Telusuri <a href="{{ route('billboard.index') }}" class="text-decoration-underline">Billboard</a> untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
