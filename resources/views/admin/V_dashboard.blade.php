@extends('layouts.V_admin')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="hero-gradient text-white rounded-4 p-4 mb-4">
        <h4 class="fw-bold mb-1">Dashboard Admin</h4>
        <p class="text-white-50 mb-0">Statistik &amp; pemantauan platform Binder</p>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-people-fill text-primary fs-2"></i>
                    <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_users'] }}</h3>
                    <small class="text-muted">Total Pengguna</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-shop text-primary fs-2"></i>
                    <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_umkm_users'] }}</h3>
                    <small class="text-muted">Pengguna UMKM</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-cash-coin text-primary fs-2"></i>
                    <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_investor_users'] }}</h3>
                    <small class="text-muted">Investor</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-grid-1x2-fill text-primary fs-2"></i>
                    <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_billboards'] }}</h3>
                    <small class="text-muted">Billboard</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-handshake-fill text-primary fs-2"></i>
                    <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_interests'] }}</h3>
                    <small class="text-muted">Total Kerja Sama</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-hourglass-split text-warning fs-2"></i>
                    <h3 class="fw-bold text-warning mb-0 mt-2">{{ $stats['pending_interests'] }}</h3>
                    <small class="text-muted">Pending</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-arrow-repeat text-info fs-2"></i>
                    <h3 class="fw-bold text-info mb-0 mt-2">{{ $stats['on_progress_interests'] }}</h3>
                    <small class="text-muted">On Progress</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-check-circle-fill text-success fs-2"></i>
                    <h3 class="fw-bold text-success mb-0 mt-2">{{ $stats['completed_interests'] }}</h3>
                    <small class="text-muted">Completed</small>
                </div>
            </div>
        </div>
    </div>

    <h5 class="section-title text-primary fw-bold mb-3">
        <i class="bi bi-handshake-fill me-2"></i>Kerja Sama Terbaru
    </h5>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Investor</th>
                        <th>UMKM</th>
                        <th>Jenis Kerja Sama</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentCooperations as $cooperation)
                        <tr>
                            <td class="fw-semibold">{{ $cooperation->investor->name ?? '-' }}</td>
                            <td>{{ $cooperation->umkm->umkm_name ?? '-' }}</td>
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
        <div class="card-footer bg-white border-0 text-end">
            <a href="{{ route('admin.cooperations') }}" class="btn btn-outline-primary btn-sm">
                Lihat Semua Kerja Sama <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
@endsection
