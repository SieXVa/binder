@extends('layouts.V_admin')

@section('title', 'Laporan UMKM')

@section('content')
    <section class="hero-gradient text-white rounded-4 p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="fw-bold mb-1">Laporan UMKM</h4>
                <p class="text-white-50 mb-0">Rekap data pengguna UMKM, billboard, dan ajuan kerja sama</p>
            </div>
            <button type="button" class="btn btn-light text-primary fw-bold no-print" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i>Print Laporan
            </button>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <h4 class="fw-bold text-primary mb-0">{{ $users->count() }}</h4>
                    <small class="text-muted">Total Pengguna UMKM</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <h4 class="fw-bold text-info mb-0">{{ $users->sum('umkm_profiles_count') }}</h4>
                    <small class="text-muted">Total Billboard</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <h4 class="fw-bold text-success mb-0">{{ $users->sum('total_interests') }}</h4>
                    <small class="text-muted">Total Ajuan Kerja Sama</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-file-earmark-bar-graph-fill text-primary me-2"></i>Rekap UMKM</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama UMKM / Pengelola</th>
                        <th>Email</th>
                        <th class="text-center">Jumlah Billboard</th>
                        <th class="text-center">Total Ajuan Kerja Sama</th>
                        <th>Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">{{ $user->umkm_profiles_count }}</td>
                            <td class="text-center fw-semibold">{{ $user->total_interests }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data UMKM.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-none d-print-block mt-3 small text-muted">
        Dicetak pada {{ now()->format('d-m-Y H:i') }} — Binder Panel Admin
    </div>
@endsection
