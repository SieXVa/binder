@extends('layouts.V_admin')

@section('title', 'Laporan Investor')
@section('subtitle', 'Rekap data pengguna investor dan perkembangan kerja samanya')

@section('header_action')
    <button type="button" class="btn-custom btn-custom-light no-print" onclick="window.print()">
        <i class="bi bi-printer"></i> Print Laporan
    </button>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-stat mb-0 h-100">
                <span class="stat-label">Total Investor</span>
                <div class="stat-value mb-0">{{ $users->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat mb-0 h-100">
                <span class="stat-label">On Progress</span>
                <div class="stat-value mb-0">{{ $users->sum('on_progress_count') }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat mb-0 h-100">
                <span class="stat-label">Completed</span>
                <div class="stat-value mb-0">{{ $users->sum('completed_count') }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat mb-0 h-100">
                <span class="stat-label">Total Pengajuan</span>
                <div class="stat-value mb-0">{{ $users->sum('ketertarikan_investor_count') }}</div>
            </div>
        </div>
    </div>

    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari investor...">
            </div>
            <span class="binder-chip"><i class="bi bi-file-earmark-bar-graph"></i> Rekap Investor</span>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Investor</th>
                        <th>Email</th>
                        <th class="text-center">Pending</th>
                        <th class="text-center">On Progress</th>
                        <th class="text-center">Completed</th>
                        <th class="text-center">Rejected</th>
                        <th class="text-center">Total Pengajuan</th>
                        <th>Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="table-order-id">{{ $loop->iteration }}</td>
                            <td class="table-product-name">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">{{ $user->pending_count }}</td>
                            <td class="text-center">{{ $user->on_progress_count }}</td>
                            <td class="text-center">{{ $user->completed_count }}</td>
                            <td class="text-center">{{ $user->rejected_count }}</td>
                            <td class="text-center table-amount">{{ $user->ketertarikan_investor_count }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted-green py-4">Belum ada data investor.</td>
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
