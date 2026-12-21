@extends('layouts.V_admin')

@section('title', 'Kerja Sama')

@section('content')
    <section class="hero-gradient text-white rounded-4 p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="fw-bold mb-1">Kerja Sama</h4>
                <p class="text-white-50 mb-0">Pantau seluruh proses kerja sama antara investor dan UMKM</p>
            </div>
            <button type="button" class="btn btn-light text-primary fw-bold no-print" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i>Print Laporan
            </button>
        </div>
    </section>

    <div class="alert alert-info border-0 shadow-sm d-flex align-items-start no-print">
        <i class="bi bi-info-circle-fill fs-5 me-2"></i>
        <div>
            Admin hanya dapat melihat informasi dan perkembangan tahapan kerja sama.
            Perubahan status dilakukan melalui alur kerja sama antara investor dan UMKM.
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-handshake-fill text-primary me-2"></i>Daftar Kerja Sama</h5>
            <span class="badge bg-primary">{{ $cooperations->count() }} Kerja Sama</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="cooperationTable">
                <thead class="table-primary">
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
                        <tr>
                            <td>
                                <span class="fw-semibold">{{ $cooperation->investor->name ?? '-' }}</span>
                                <small class="d-block text-muted">{{ $cooperation->investor->email ?? '' }}</small>
                            </td>
                            <td>
                                @if ($cooperation->umkm)
                                    <a href="{{ route('billboard.detail', $cooperation->umkm_id) }}" class="text-decoration-none fw-semibold">
                                        {{ $cooperation->umkm->umkm_name }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $cooperation->cooperation_type_label }}</td>
                            <td>{{ $cooperation->created_at->format('d M Y') }}</td>
                            <td><span class="badge {{ $cooperation->status_badge }}">{{ $cooperation->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kerja sama.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-none d-print-block mt-3 small text-muted">
        Dicetak pada {{ now()->format('d-m-Y H:i') }} — Binder Panel Admin
    </div>
@endsection
