@extends('layouts.V_admin')

@section('title', 'Laporan UMKM')
@section('subtitle', 'Rekap data pengguna UMKM, billboard, dan ajuan kerja sama')

@section('header_action')
    <button type="button" class="btn-custom btn-custom-light no-print" onclick="window.print()">
        <i class="bi bi-printer"></i> Print Laporan
    </button>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-4">
            <div class="card card-stat mb-0 h-100">
                <span class="stat-label">Total Pengguna UMKM</span>
                <div class="stat-value mb-0">{{ $users->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card card-stat mb-0 h-100">
                <span class="stat-label">Total Billboard</span>
                <div class="stat-value mb-0">{{ $users->sum('profil_umkm_count') }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card card-stat mb-0 h-100">
                <span class="stat-label">Total Ajuan Kerja Sama</span>
                <div class="stat-value mb-0">{{ $users->sum('total_interests') }}</div>
            </div>
        </div>
    </div>

    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari UMKM...">
            </div>
            <span class="binder-chip"><i class="bi bi-file-earmark-bar-graph"></i> Rekap UMKM</span>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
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
                            <td class="table-order-id">{{ $loop->iteration }}</td>
                            <td class="table-product-name">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">{{ $user->profil_umkm_count }}</td>
                            <td class="text-center table-amount">{{ $user->total_interests }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted-green py-4">Belum ada data UMKM.</td>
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
