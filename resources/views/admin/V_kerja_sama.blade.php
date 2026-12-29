@extends('layouts.V_admin')

@section('title', 'Kerja Sama')
@section('subtitle', 'Pantau seluruh proses kerja sama antara investor dan UMKM. Admin hanya dapat melihat informasi dan perkembangan tahapan kerja sama.')

@section('header_action')
    <button type="button" class="btn-custom btn-custom-light no-print" onclick="window.print()">
        <i class="bi bi-printer"></i> Print Laporan
    </button>
@endsection

@section('content')
    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari kerja sama...">
            </div>
            <span class="binder-chip"><i class="bi bi-handshake"></i> {{ $cooperations->count() }} Kerja Sama</span>
        </div>
        <div class="table-responsive">
            <table class="table-custom" id="cooperationTable">
                <thead>
                    <tr>
                        <th>Nama Investor</th>
                        <th>Nama UMKM</th>
                        <th>Jenis Kerja Sama</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cooperations as $cooperation)
                        @php
                            $badgeClass = match ($cooperation->status) {
                                'completed' => 'success',
                                'rejected' => 'failed',
                                default => 'pending',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="table-user-name">{{ $cooperation->investor->name ?? '-' }}</div>
                                <div class="table-user-sub">{{ $cooperation->investor->email ?? '' }}</div>
                            </td>
                            <td>
                                @if ($cooperation->umkm)
                                    <a href="{{ route('billboard.show', $cooperation->umkm_id) }}" class="table-product-name text-decoration-none">
                                        {{ $cooperation->umkm->umkm_name }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $cooperation->cooperation_type_label }}</td>
                            <td>{{ $cooperation->created_at->format('d M Y') }}</td>
                            <td><span class="badge-table {{ $badgeClass }}">{{ $cooperation->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted-green py-4">Belum ada kerja sama.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-none d-print-block mt-3 small text-muted">
        Dicetak pada {{ now()->format('d-m-Y H:i') }} &mdash; Binder Panel Admin
    </div>
@endsection
